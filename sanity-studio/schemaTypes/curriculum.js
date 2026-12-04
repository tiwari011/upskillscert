export default {
  name: 'curriculumModule',
  title: 'PMP Curriculum Modules',
  type: 'document',
  fields: [
    { name: 'number', title: 'Module Number', type: 'number', validation: (Rule) => Rule.required() },
    { name: 'title', title: 'Module Title', type: 'string', validation: (Rule) => Rule.required() },
    { name: 'lessons', title: 'Lessons & Duration (e.g. 6 Lessons · 5 Hours)', type: 'string' },
    { name: 'topics', title: 'Topics Covered', type: 'array', of: [{ type: 'string' }] },
  ],
};
