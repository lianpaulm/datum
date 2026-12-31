export const projectStatuses = {
    'in-progress': 'In Progress',
    completed: 'Completed',
    archived: 'Archived',
} as const;

export const stageNames = [
    'Discovery',
    'Planning',
    'UI Design',
    'Architecture',
    'Database & API',
    'Development',
    'Testing',
    'Deployment',
    'Maintenance',
] as const;

export type ProjectStatus = keyof typeof projectStatuses;

export interface Project {
    id: number;
    name: string;
    description: string | null;
    icon: string | null;
    current_stage: number;
    updated_at: string | null;
    status: ProjectStatus;
    resolved_stages: number;
    progress: number;
}
