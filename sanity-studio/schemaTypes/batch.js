export default {
  name: 'batch',
  title: 'USA Training Batches',
  type: 'document',
  fields: [
    { name: 'course', title: 'Course Name', type: 'string', validation: (Rule) => Rule.required() },
    { name: 'fullDate', title: 'Full Start Date (e.g. Dec 7, 2026)', type: 'string' },
    { name: 'day', title: 'Day (e.g. 07)', type: 'string' },
    { name: 'month', title: 'Month (e.g. Dec)', type: 'string' },
    { name: 'tz', title: 'US / Global Time Zone', type: 'string', options: { list: ['ET', 'CT', 'MT', 'PT', 'IST'] } },
    { name: 'timeLabel', title: 'Time Label (e.g. ET — Sat 9AM–1PM)', type: 'string' },
    { name: 'format', title: 'Format', type: 'string', options: { list: ['Weekend', 'Weekday'] } },
    { name: 'duration', title: 'Duration (e.g. 5 Weekends)', type: 'string' },
    { name: 'status', title: 'Seat Status', type: 'string' },
    { name: 'price', title: 'Batch Price', type: 'string' },
    { name: 'order', title: 'Display Order', type: 'number' },
  ],
};
