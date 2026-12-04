export default {
  name: 'trainer',
  title: 'Instructors / Trainers',
  type: 'document',
  fields: [
    { name: 'name', title: 'Full Name', type: 'string', validation: (Rule) => Rule.required() },
    { name: 'initials', title: 'Fallback Initials', type: 'string' },
    { name: 'title', title: 'Role / Title', type: 'string' },
    { name: 'photo', title: 'Trainer Headshot', type: 'image', options: { hotspot: true } },
    { name: 'badges', title: 'Verified Credentials', type: 'array', of: [{ type: 'string' }] },
    { name: 'bio', title: 'Biography', type: 'text', rows: 4 },
    { name: 'order', title: 'Display Order', type: 'number' },
  ],
};
