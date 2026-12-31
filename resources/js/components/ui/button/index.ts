import type { VariantProps } from "class-variance-authority"
import { cva } from "class-variance-authority"

export { default as Button } from "./Button.vue"

export const buttonVariants = cva(
  "relative inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-colors disabled:pointer-events-none disabled:border disabled:border-border disabled:bg-surface-subtle disabled:text-muted-foreground [&_svg]:pointer-events-none shrink-0 [&_svg]:shrink-0 border border-transparent outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-1 focus-visible:ring-offset-background aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive",
  {
    variants: {
      variant: {
        default:
          "border-primary bg-primary text-primary-foreground hover:bg-primary/90",
        destructive:
          "border-destructive bg-destructive text-destructive-foreground hover:bg-destructive/95",
        outline:
          "border-border bg-surface-default hover:bg-surface-neutral hover:text-foreground",
        secondary:
          "border-border bg-surface-default text-secondary-foreground hover:bg-surface-neutral hover:text-foreground",
        ghost:
          "hover:bg-surface-neutral hover:text-foreground",
        text: "text-muted-foreground hover:text-foreground",
        link: "text-primary underline-offset-4 hover:underline",
      },
      size: {
        "default": "h-11 px-4 [&_svg:not([class*='size-'])]:size-4",
        "sm": "h-9 px-3 [&_svg:not([class*='size-'])]:size-4",
        "lg": "h-11 px-5 [&_svg:not([class*='size-'])]:size-4",
        "icon": "size-11 [&_svg:not([class*='size-'])]:size-4",
        "icon-sm": "size-9 [&_svg:not([class*='size-'])]:size-4",
        "icon-lg": "size-11 [&_svg:not([class*='size-'])]:size-4",
      },
    },
    defaultVariants: {
      variant: "default",
      size: "default",
    },
  },
)
export type ButtonVariants = VariantProps<typeof buttonVariants>
