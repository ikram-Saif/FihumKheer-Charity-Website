const UrgentNeeds = {
    // Config for button types
    types: {
        donor: {
            icon: 'fa-gift',
            labelKey: 'urgentNeedTypes.donor',
            class: 'donate',
            attrs: (p) => `href="#" data-project-id="${p.id}" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"`
        },
        volunteer: {
            icon: 'fa-hand-holding-heart',
            labelKey: 'urgentNeedTypes.volunteer',
            class: 'volunteer',
            attrs: () => `href="volunteer-form.php"`
        },
        partner: {
            icon: 'fa-handshake',
            labelKey: 'urgentNeedTypes.partner',
            class: 'partner',
            attrs: () => `href="contact.php"`
        }
    },

    /**
     * Generates HTML for buttons based on project needs
     * @param {object} project 
     */
    generateActionButtonsHtml: function (project) {
        if (!project.urgentNeeds?.length) return '';

        return project.urgentNeeds.map(type => {
            const cfg = this.types[type];
            if (!cfg) return '';

            // Prioritize i18n label if available, fallback to key (user should ensure keys exist)
            const label = (typeof i18next !== 'undefined') ? i18next.t(cfg.labelKey) : type;

            // [Icon] [Label] structure (Leading Icon)
            return `<a ${cfg.attrs(project)} class="action ${cfg.class}">
                        <span class="me-1"><i class="fa-solid ${cfg.icon}"></i></span>
                        <span data-i18n="${cfg.labelKey}">${label}</span>
                    </a>`;
        }).join('');
    },

    /**
     * Generates a section with title and buttons
     */
    generateSectionHtml: function (project) {
        const buttons = this.generateActionButtonsHtml(project);
        if (!buttons) return '';

        const label = (typeof i18next !== 'undefined') ? i18next.t('projects.urgentNeedLabel') : 'Urgent Needs';

        return `<div class="urgent-needs-section mt-4 pt-3 border-top">
                    <h6 class="mb-3 urgent-needs-title" data-i18n="projects.urgentNeedLabel">${label}</h6>
                    <div class="d-flex gap-2 flex-wrap">${buttons}</div>
                </div>`;
    },

    /**
     * Generates ribbon HTML
     */
    generateRibbonHtml: function (project) {
        if (!project.urgentNeeds?.length) return '';
        const label = (typeof i18next !== 'undefined') ? i18next.t('projects.urgentNeedLabel') : 'Urgent Needs';
        return `<div class="urgent-ribbon">${label}</div>`;
    },

    /**
     * Generates overlay wrapper
     */
    generateOverlayHtml: function (project) {
        const buttons = this.generateActionButtonsHtml(project);
        return buttons ? `<div class="urgent-overlay"><div class="urgent-actions">${buttons}</div></div>` : '';
    },

    /**
     * Generates both ribbon and overlay HTML
     */
    generateRibbonAndOverlayHtml: function (project) {
        return this.generateRibbonHtml(project) + this.generateOverlayHtml(project);
    },

    /**
     * Updates canvas content efficiently
     */
    processDonate: function (project) {
        if (!project) return console.error("No project data");

        // Helper to set text content safely
        const setText = (id, val) => { const el = document.getElementById(id); if (el) el.innerText = val; };

        // Update Image
        const img = document.getElementById("canvas_project_img");
        if (img) img.src = project.image || project.sliderImage;

        // Update Text Fields
        setText("canvas_project_name", project.name);
        setText("canvas_project_goal", project.goal);
        setText("canvas_project_raised", project.raised);

        // Update Progress
        const prog = document.getElementById("canvas_project_progress");
        if (prog) {
            prog.innerText = project.progress + '%';
            prog.parentElement.style.width = project.progress + '%';
        }

        // Update Urgent Tags
        const tags = document.getElementById("canvas-urgent-tags");
        if (tags) {
            const buttons = this.generateActionButtonsHtml(project);
            if (buttons) {
                const label = (typeof i18next !== 'undefined') ? i18next.t('projects.urgentNeedLabel') : 'Urgent Needs';
                tags.innerHTML = `<h6 class="mb-3" data-i18n="projects.urgentNeedLabel">${label}:</h6>
                                  <div class="d-flex gap-2 flex-wrap mb-3">${buttons}</div>`;
            } else {
                tags.innerHTML = '';
            }
        }
    },

    /**
     * Initializes Recent Project logic (Moved from index.php)
     */
    initRecentProject: function () {
        if (typeof i18next === 'undefined') return;
        const recentProject = i18next.t("recentProjects", { returnObjects: true });

        // Handle Recent Project Donation Click
        const donateBtn = document.getElementById("recent-pro");
        if (donateBtn) {
            const newBtn = donateBtn.cloneNode(true);
            donateBtn.parentNode.replaceChild(newBtn, donateBtn);
            newBtn.addEventListener("click", () => this.processDonate(recentProject));
        }

        // Render Tags and Overlay for Recent Project
        const imageContainer = document.getElementById('recent-project-image-container');
        if (imageContainer) {
            imageContainer.querySelectorAll('.urgent-ribbon, .urgent-overlay').forEach(el => el.remove());
            imageContainer.insertAdjacentHTML('beforeend', this.generateRibbonAndOverlayHtml(recentProject));
        }

        const tagContainer = document.getElementById('recent-project-tags');
        if (tagContainer) {
            if (recentProject.urgentNeeds && recentProject.urgentNeeds.length > 0) {
                tagContainer.parentElement.innerHTML = this.generateSectionHtml(recentProject);
            }
        }
    }
};

// Expose globally for app.js
window.loadRecentProjectTags = function () { UrgentNeeds.initRecentProject(); };
