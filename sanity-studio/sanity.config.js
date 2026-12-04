import { defineConfig } from 'sanity';
import { structureTool } from 'sanity/structure';
import { table } from '@sanity/table';
import { schemaTypes } from './schemaTypes';

export default defineConfig({
  name: 'upskillscert',
  title: 'UpskillsCert Content Studio',
  projectId: process.env.SANITY_STUDIO_PROJECT_ID || 'tw7glgqa',
  dataset: process.env.SANITY_STUDIO_DATASET || 'production',
  plugins: [structureTool(), table()],
  schema: {
    types: schemaTypes,
  },
});
