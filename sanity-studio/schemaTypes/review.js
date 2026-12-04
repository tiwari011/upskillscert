export default {
  name: 'review',
  title: 'Student Reviews',
  type: 'document',
  fields: [
    { name: 'name', title: 'Student Name', type: 'string', validation: (Rule) => Rule.required() },
    { name: 'initials', title: 'Initials', type: 'string' },
    { name: 'role', title: 'Role & Location (e.g. Senior PM, Chicago IL)', type: 'string' },
    { name: 'rating', title: 'Star Rating (1–5)', type: 'number', initialValue: 5 },
    { name: 'text', title: 'Review Quote', type: 'text', rows: 4 },
    { name: 'sourceLabel', title: 'Review Source Label (e.g. Google Review)', type: 'string' },
    { name: 'sourceUrl', title: 'Verified Review Source URL', type: 'url' },
    { name: 'order', title: 'Display Order', type: 'number' },
  ],
};
