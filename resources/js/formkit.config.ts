import { generateClasses } from '@formkit/themes';
import { defaultConfig } from '@formkit/vue';

/**
 * FormKit setup. We give every FormKit input Tailwind classes so the
 * forms match the starter kit's look in light and dark mode.
 */
export default defaultConfig({
    config: {
        classes: generateClasses({
            global: {
                outer: 'mb-4 formkit-disabled:opacity-60',
                label: 'mb-1.5 block text-sm font-medium',
                inner: 'w-full',
                input: 'w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 formkit-invalid:border-red-500',
                help: 'mt-1 text-xs text-muted-foreground',
                messages: 'mt-1.5 list-none p-0',
                message: 'text-sm text-red-600 dark:text-red-500',
            },
            textarea: {
                input: 'min-h-28 resize-y',
            },
            submit: {
                outer: 'mb-0',
                input: '$reset w-auto cursor-pointer rounded-md border-0 bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow-xs hover:bg-primary/90 focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-60',
            },
            form: {
                messages: 'mb-3 list-none p-0',
            },
        }),
    },
});
