export default {
  name: 'faq',
  title: 'FAQs',
  type: 'document',
  fields: [
    { name: 'q', title: 'Question', type: 'string', validation: (Rule) => Rule.required() },
    { name: 'a', title: 'Answer', type: 'text', rows: 4, validation: (Rule) => Rule.required() },
    { name: 'order', title: 'Display Order', type: 'number' },
  ],
};
