document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-project-id]');
    if (btn) {
        // Check if it's treated as a donate trigger (has offcanvas toggle)
        if (btn.getAttribute('data-bs-toggle') === 'offcanvas') {
            const id = btn.getAttribute("data-project-id");

            // Fetch latest project data
            let project = null;
            const projects = i18next.t("projects.projectsList", { returnObjects: true });

            if (Array.isArray(projects)) {
                project = projects.find(p => p.id === id);
            }

            // Fallback: Check recentProjects if not found in list (e.g. for homepage featured project)
            if (!project) {
                const recentProject = i18next.t("recentProjects", { returnObjects: true });
                if (recentProject && recentProject.id === id) {
                    project = recentProject;
                }
            }

            if (project) {
                UrgentNeeds.processDonate(project);
            }
        }
    }
});
