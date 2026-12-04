export default {
  name: 'blogPost',
  title: 'Blog Posts',
  type: 'document',
  fields: [
    { name: 'title', title: 'Article Title', type: 'string', validation: (Rule) => Rule.required() },
    { name: 'slug', title: 'URL Slug', type: 'slug', options: { source: 'title' }, validation: (Rule) => Rule.required() },
    { name: 'category', title: 'Category', type: 'string' },
    { name: 'authorName', title: 'Author Name', type: 'string' },
    { name: 'authorPhoto', title: 'Author Photo', type: 'image', options: { hotspot: true } },
    { name: 'publishedAt', title: 'Published Date', type: 'datetime' },
    { name: 'readTime', title: 'Read Time (e.g. 8 mins read)', type: 'string' },
    { name: 'views', title: 'Views (Optional)', type: 'string' },
    {
      name: 'coverImage',
      title: 'Cover Image',
      type: 'image',
      options: { hotspot: true },
      fields: [{ name: 'alt', title: 'Alt Text (SEO)', type: 'string' }],
    },
    { name: 'excerpt', title: 'Short Summary / Excerpt', type: 'text', rows: 3 },
    {
      name: 'body',
      title: 'Article Content (Rich Text, Images, Links & Tables)',
      type: 'array',
      of: [
        {
          type: 'block',
          styles: [
            { title: 'Normal', value: 'normal' },
            { title: 'Heading (H2)', value: 'h2' },
            { title: 'Subheading (H3)', value: 'h3' },
            { title: 'Small Heading (H4)', value: 'h4' },
            { title: 'Quote', value: 'blockquote' },
          ],
          lists: [
            { title: 'Bullet List', value: 'bullet' },
            { title: 'Numbered List', value: 'number' },
          ],
          marks: {
            decorators: [
              { title: 'Bold', value: 'strong' },
              { title: 'Italic', value: 'em' },
              { title: 'Code', value: 'code' },
            ],
            annotations: [
              {
                name: 'link',
                title: 'External Website Link',
                type: 'object',
                fields: [
                  { name: 'href', title: 'URL (https://...)', type: 'url', validation: (Rule) => Rule.uri({ scheme: ['http', 'https'] }) },
                  { name: 'blank', title: 'Open in new tab', type: 'boolean', initialValue: true },
                ],
              },
              {
                name: 'internalLink',
                title: 'Internal Website Page Link',
                type: 'object',
                fields: [
                  {
                    name: 'path',
                    title: 'Select Website Page',
                    type: 'string',
                    options: {
                      list: [
                        { title: 'Homepage (/)', value: '/' },
                        { title: 'PMP Certification Training', value: '/pmp-certification-training/' },
                        { title: 'Online PMP Training', value: '/online-pmp-training/' },
                        { title: 'PMP Course Curriculum', value: '/pmp-course-curriculum/' },
                        { title: 'USA Training Schedule', value: '/pmp-training-schedule/' },
                        { title: 'All Courses', value: '/courses/' },
                        { title: 'Corporate Training', value: '/corporate-training/' },
                        { title: 'Our Trainers', value: '/our-trainers/' },
                        { title: 'Student Reviews', value: '/student-reviews/' },
                        { title: 'Contact Us', value: '/contact-us/' },
                      ],
                    },
                  },
                  {
                    name: 'customPath',
                    title: 'Or Custom Internal Path (e.g. /blog/pmp-cost/)',
                    type: 'string',
                  },
                ],
              },
            ],
          },
        },
        {
          type: 'image',
          options: { hotspot: true },
          fields: [
            { name: 'alt', title: 'Alt Text (SEO)', type: 'string' },
            { name: 'caption', title: 'Image Caption (Optional)', type: 'string' },
          ],
        },
        { type: 'table' },
        {
          name: 'callout',
          title: 'Callout / Tip Box',
          type: 'object',
          fields: [
            { name: 'title', title: 'Box Title', type: 'string' },
            { name: 'text', title: 'Box Text', type: 'text', rows: 3 },
          ],
        },
      ],
    },
    {
      name: 'faqs',
      title: 'Blog FAQs (Optional)',
      type: 'array',
      of: [
        {
          type: 'object',
          fields: [
            { name: 'q', title: 'Question', type: 'string', validation: (Rule) => Rule.required() },
            { name: 'a', title: 'Answer', type: 'text', rows: 3, validation: (Rule) => Rule.required() },
          ],
          preview: {
            select: { title: 'q', subtitle: 'a' },
          },
        },
      ],
    },
    { name: 'seoTitle', title: 'SEO Meta Title (Optional)', type: 'string' },
    { name: 'seoDescription', title: 'SEO Meta Description (Optional)', type: 'text', rows: 2 },
  ],
};
