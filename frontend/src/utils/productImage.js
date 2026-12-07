/**
 * Resolve a product primary image URL from API or mock shapes.
 */
export function resolveProductImage(product, fallback = '/images/products/placeholder.png') {
  if (!product || typeof product !== 'object') return fallback;

  const primary = product.primary_image;
  if (typeof primary === 'string' && primary) return primary;
  if (primary?.url || primary?.image_url) return primary.url || primary.image_url;

  if (typeof product.primary_image_url === 'string' && product.primary_image_url) {
    return product.primary_image_url;
  }

  const gallery = Array.isArray(product.images) ? product.images[0] : null;
  if (typeof gallery === 'string' && gallery) return gallery;
  if (gallery?.url || gallery?.image_url) return gallery.url || gallery.image_url;

  return fallback;
}
