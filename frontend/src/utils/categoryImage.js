/**
 * Resolve a category cover image: CMS URL first, then slug-based defaults.
 */
const DEFAULT_BY_SLUG = {
  'servers-and-workstations': '/images/categories/servers.jpg',
  'networking-equipment': '/images/categories/networking.jpg',
  'storage-solutions': '/images/categories/storage.jpg',
  'power-solutions': '/images/categories/power.jpg',
  'security-solutions': '/images/categories/security.jpg',
  'audio-visual-solutions': '/images/categories/av.jpg',
  'computers-and-accessories': '/images/categories/computers.jpg',
  'data-center-infrastructure': '/images/categories/datacenter.jpg',
  'it-accessories': '/images/categories/accessories.jpg',
};

const KEYWORD_FALLBACKS = [
  { match: /server|workstation|compute|gpu/i, path: '/images/categories/servers.jpg' },
  { match: /network|switch|router|wifi|wireless/i, path: '/images/categories/networking.jpg' },
  { match: /storage|nas|san|nvme|flash/i, path: '/images/categories/storage.jpg' },
  { match: /power|ups|pdu|battery/i, path: '/images/categories/power.jpg' },
  { match: /security|firewall|surveillance/i, path: '/images/categories/security.jpg' },
  { match: /audio|visual|av |video|matrix/i, path: '/images/categories/av.jpg' },
  { match: /computer|desktop|kvm|client/i, path: '/images/categories/computers.jpg' },
  { match: /data.?center|rack|cabinet|infrastructure|cooling/i, path: '/images/categories/datacenter.jpg' },
  { match: /accessor|cable|patch|fiber|shelf/i, path: '/images/categories/accessories.jpg' },
];

const DEFAULT_IMAGE = '/images/categories/datacenter.jpg';

export function resolveCategoryImage(category) {
  if (!category || typeof category !== 'object') return DEFAULT_IMAGE;

  const uploaded = category.image_url || category.image || category.cover_url;
  if (typeof uploaded === 'string' && uploaded.trim()) {
    return uploaded.trim();
  }

  const slug = String(category.slug || '').toLowerCase();
  if (slug && DEFAULT_BY_SLUG[slug]) {
    return DEFAULT_BY_SLUG[slug];
  }

  const name = String(category.name || '');
  for (const entry of KEYWORD_FALLBACKS) {
    if (entry.match.test(slug) || entry.match.test(name)) {
      return entry.path;
    }
  }

  return DEFAULT_IMAGE;
}
