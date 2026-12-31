export type RequirementType = 'functional' | 'non_functional' | 'business_rule';

export interface Requirement {
    id: number;
    type: RequirementType;
    description: string;
}
