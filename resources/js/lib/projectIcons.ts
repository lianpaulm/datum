import {
    Archive,
    BriefcaseBusiness,
    Calendar,
    ChartColumn,
    ChartPie,
    Code,
    CreditCard,
    Database,
    DollarSign,
    Folder,
    Globe,
    Layers,
    Package,
    ShoppingCart,
    Ticket,
    TrendingUp,
    Wallet,
} from '@lucide/vue';
import type { LucideIcon } from '@lucide/vue';
import categories from '../../data/project-icons.json';

export type ProjectIcon = keyof typeof categories;
const categoryStyles: Record<string, string> = {
    project: 'bg-accent-project-surface border-accent-project-border text-accent-project-icon',
    technical: 'bg-accent-blue-surface border-accent-blue-border text-accent-blue-icon',
    finance: 'bg-accent-green-surface border-accent-green-border text-accent-green-icon',
    portfolio: 'bg-accent-warm-surface border-accent-warm-border text-accent-warm-text',
};
export const projectIcons: Record<ProjectIcon, LucideIcon> = {
    folder: Folder,
    package: Package,
    layers: Layers,
    calendar: Calendar,
    code: Code,
    database: Database,
    ticket: Ticket,
    globe: Globe,
    briefcase: BriefcaseBusiness,
    archive: Archive,
    wallet: Wallet,
    'credit-card': CreditCard,
    'shopping-cart': ShoppingCart,
    'dollar-sign': DollarSign,
    'pie-chart': ChartPie,
    'bar-chart': ChartColumn,
    'trending-up': TrendingUp,
};

export const iconNames = Object.keys(categories) as ProjectIcon[];
export function resolveIcon(name: string | null): ProjectIcon {
    return name && Object.hasOwn(categories, name) ? (name as ProjectIcon) : 'folder';
}
export function iconColor(name: ProjectIcon): string {
    return categoryStyles[categories[name]];
}
export function projectHoverColor(name: ProjectIcon): string {
    const colors: Record<string, string> = {
        project:
            'hover:border-accent-project-border focus-visible:border-accent-project-border focus-visible:ring-accent-project-border',
        technical:
            'hover:border-accent-blue-border focus-visible:border-accent-blue-border focus-visible:ring-accent-blue-border',
        finance:
            'hover:border-accent-green-border focus-visible:border-accent-green-border focus-visible:ring-accent-green-border',
        portfolio:
            'hover:border-accent-warm-border focus-visible:border-accent-warm-border focus-visible:ring-accent-warm-border',
    };
    return colors[categories[name]] ?? colors.project;
}
export function matchesIcon(name: ProjectIcon, query: string): boolean {
    return (name.replaceAll('-', ' ') + ' ' + categories[name]).includes(
        query.trim().toLowerCase().replaceAll('-', ' '),
    );
}
