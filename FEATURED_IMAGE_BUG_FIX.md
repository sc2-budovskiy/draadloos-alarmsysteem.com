# Featured Image Bug Fix Documentation

**Date:** 2025-12-26
**Issue:** Featured image selection doesn't save in WordPress admin

---

## Symptom

When editing a page/post in WordPress admin:
1. Click "Set featured image" in the Featured Image metabox
2. Select an image from the Media Library
3. Click "Set featured image" button
4. Modal closes but the featured image doesn't appear
5. The `_thumbnail_id` hidden field remains `-1`

---

## Investigation Process

### 1. Initial Console Errors Found

```
TypeError: Cannot read properties of null (reading 'className')
    at Object.syncTemplate (carbon-fields/assets/js/containers.js:546)
```

This Carbon Fields JavaScript error was a hint but not the direct cause.

### 2. AJAX Request Analysis

When clicking "Set featured image" button, the `wp.media.featuredImage.set()` function should:
1. Make an AJAX call to `get-post-thumbnail-html`
2. Update the Featured Image metabox HTML
3. Update the `_thumbnail_id` hidden field

**Problem:** The AJAX call was returning `403 Forbidden` with response `-1`.

### 3. Nonce Verification Failure

The WordPress AJAX action `get-post-thumbnail-html` (in `wp-admin/includes/ajax-actions.php:2777`) expects:
```php
check_ajax_referer( "update-post_$post_id" );
```

The JavaScript code in `wp-includes/js/media-editor.js` (line 624-627) sends:
```javascript
wp.media.post( 'get-post-thumbnail-html', {
    post_id:      settings.post.id,
    thumbnail_id: settings.post.featuredImageId,
    _wpnonce:     settings.post.nonce  // <-- THIS WAS UNDEFINED!
});
```

### 4. Missing Nonce Discovery

Checking `wp.media.view.settings.post` revealed:
```javascript
{
  "featuredImageId": -1,
  "id": 1447
  // "nonce" is MISSING!
}
```

The `nonce` property should be set by WordPress in `wp-includes/media.php:4946-4948`:
```php
$settings['post'] = array(
    'id'    => $post->ID,
    'nonce' => wp_create_nonce( 'update-post_' . $post->ID ),
);
```

---

## Root Cause

**Carbon Fields plugin** (`wp-content/plugins/carbon-fields/core/Field/Field.php:837`) calls:
```php
wp_enqueue_media();
```

This call is made **without** the `post` argument. When this happens before or interferes with WordPress's own `wp_enqueue_media(['post' => $post])` call on the post edit screen, the `settings.post.nonce` value is not properly set.

### Why This Happens

1. WordPress calls `wp_enqueue_media(['post' => $post])` on post edit screens
2. This should set `wp.media.view.settings.post.nonce`
3. Carbon Fields calls `wp_enqueue_media()` without arguments
4. Due to script loading order or re-initialization, the nonce gets lost
5. The Featured Image AJAX call fails with 403 Forbidden

---

## Verification

Manually calling the AJAX with the correct nonce from `_wpnonce` field works:
```javascript
jQuery.ajax({
  url: ajaxurl,
  type: 'POST',
  data: {
    action: 'get-post-thumbnail-html',
    post_id: 1447,
    thumbnail_id: 7636,
    _wpnonce: document.getElementById('_wpnonce').value  // Uses page's nonce
  },
  success: function(response) {
    jQuery('#postimagediv .inside').html(response.data);
  }
});
```

This successfully updates the Featured Image metabox.

---

## Solution

Add a JavaScript fix that ensures `wp.media.view.settings.post.nonce` is set to the correct value from the page's `_wpnonce` field.

### Code Added to functions.php

```php
/**
 * Fix missing featured image nonce caused by Carbon Fields plugin
 *
 * Carbon Fields calls wp_enqueue_media() without the post argument,
 * which can cause wp.media.view.settings.post.nonce to be undefined.
 * This fix ensures the nonce is always available for the featured image AJAX call.
 *
 * @see wp-includes/js/media-editor.js - wp.media.featuredImage.set()
 * @see wp-admin/includes/ajax-actions.php - wp_ajax_get_post_thumbnail_html()
 */
add_action('admin_footer-post.php', 'fix_featured_image_nonce');
add_action('admin_footer-post-new.php', 'fix_featured_image_nonce');
function fix_featured_image_nonce() {
    global $post;
    if (!$post) return;
    ?>
    <script>
    if (typeof wp !== 'undefined' && wp.media && wp.media.view && wp.media.view.settings && wp.media.view.settings.post) {
        if (!wp.media.view.settings.post.nonce) {
            wp.media.view.settings.post.nonce = '<?php echo wp_create_nonce('update-post_' . $post->ID); ?>';
        }
    }
    </script>
    <?php
}
```

---

## Alternative Solutions

1. **Update Carbon Fields** to a newer version that may fix this issue
2. **Report bug** to Carbon Fields maintainers
3. **Use a filter** on `media_view_settings` to ensure nonce is always set:

```php
add_filter('media_view_settings', function($settings, $post) {
    if ($post && !isset($settings['post']['nonce'])) {
        $settings['post']['nonce'] = wp_create_nonce('update-post_' . $post->ID);
    }
    return $settings;
}, 999, 2);
```

---

## Files Involved

| File | Role |
|------|------|
| `wp-includes/js/media-editor.js` | Contains `wp.media.featuredImage.set()` |
| `wp-includes/media.php:4946` | Should set `settings.post.nonce` |
| `wp-admin/includes/ajax-actions.php:2777` | Checks nonce with `check_ajax_referer()` |
| `carbon-fields/core/Field/Field.php:837` | Problematic `wp_enqueue_media()` call |

---

## Testing

After applying the fix:
1. Edit any page/post
2. Click "Set featured image"
3. Select an image
4. Click "Set featured image" button
5. Image should now appear in the Featured Image metabox
6. Click "Update" to save
7. Refresh page - featured image should persist
