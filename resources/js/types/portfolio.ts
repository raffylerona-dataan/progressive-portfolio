export interface PortfolioProject {
    id: number;
    title: string;
    description: string;
    category: string;
    technologies: string | null;
    project_url: string | null;
    image_url: string | null;
}
