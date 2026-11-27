import {defineConfig} from 'vitest/config';

// Keep browser tests outside the unit suite's tests/e2e exclusion.
export default defineConfig({
    test: {
        environment: 'node',
        include: ['tests/e2e/**/*.e2e.test.ts'],
        fileParallelism: false,
    },
});
