export default {
  name: 'siteSettings',
  title: 'Site Settings (Global & Hero)',
  type: 'document',
  fields: [
    { name: 'phone', title: 'USA Phone', type: 'string' },
    { name: 'phoneCanada', title: 'Canada Phone', type: 'string' },
    { name: 'phoneIndia', title: 'India Phone', type: 'string' },
    { name: 'email', title: 'Primary / Topbar Email', type: 'string' },
    { name: 'supportEmail', title: 'Support Email', type: 'string' },
    { name: 'addressUsa', title: 'USA Office Address', type: 'text', rows: 2 },
    { name: 'addressIndia', title: 'India Office Address', type: 'text', rows: 2 },
    { name: 'hours', title: 'Business Hours (ET)', type: 'string' },
    { name: 'heroHeadline', title: 'Hero Headline', type: 'string' },
    { name: 'heroSubtext', title: 'Hero Supporting Copy', type: 'text', rows: 3 },
    { name: 'pmiDisclaimer', title: 'PMI Credential Disclaimer', type: 'text', rows: 2 },
    { name: 'trustLogos', title: 'Trust Bar Industries / Logos', type: 'array', of: [{ type: 'string' }] },
    {
      name: 'stats',
      title: 'Verified Trust Statistics',
      type: 'array',
      of: [{
        type: 'object',
        fields: [
          { name: 'value', title: 'Value', type: 'string' },
          { name: 'label', title: 'Label', type: 'string' },
        ],
      }],
    },
  ],
};
