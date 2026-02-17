
function loadProjectDetail() {
  // Get the project id from URL
  const urlParams = new URLSearchParams(window.location.search);
  const projectId = urlParams.get('id');
  if (!projectId) return;

  console.log("Loading Project Detail for ID:", projectId);

  // Get projects from i18next
  const projects = i18next.t("projects.projectsList", { returnObjects: true });

  if (!Array.isArray(projects)) {
    console.error("Failed to load projects list. i18next returned:", projects);
    return;
  }

  // Find the project by ID
  const project = projects.find(p => p.id === projectId);
  if (!project) {
    document.getElementById('project-detail-container').innerHTML = `<h3 class="text-center mt-5">Project Not Found</h3>`;
    return;
  }

  const images = project.images || [];
  const eximg = project.extraImages || [];
  const activ = project.activites ? project.activites.list : []

  // Build carousel indicators
  const indicators = images.map((img, idx) =>
    `<button type="button" data-bs-target="#carouselExample" data-bs-slide-to="${idx}" ${idx === 0 ? 'class="active" aria-current="true"' : ''} aria-label="Slide ${idx + 1}"></button>`
  ).join('');

  // Build carousel slides
  const slides = images.map((img, idx) =>
    `<div class="carousel-item image ${idx === 0 ? 'active' : ''}"><img class="image" src="${img}" alt="Slide ${idx + 1}"></div>`
  ).join('');

  // Extra images for grid
  const extraImages = eximg.length > 0 ? eximg.map(img =>
    `<div class="col-6"><div class="image"><img src="${img}" alt="image"></div></div>`
  ).join('') : ``;

  const projectActivities = activ.length > 0
    ? `<h4 class="mb-20">Project Activities:</h4>
     ${activ.map(Activity => `
        <p class="mb-1">
          <svg class="me-1" width="18" height="18" viewBox="0 0 18 18" fill="none"
            xmlns="http://www.w3.org/2000/svg">
           <g clip-path="url(#clip0_20_5)">
                 <path
                  d="M17.4853 2.46073C17.2205 2.19547 16.7909 2.19502 16.5261 2.4596L8.38765 10.5765L5.45133 7.38742C5.1976 7.112 4.76863 7.09415 4.49276 7.34783C4.2171 7.60156 4.19945 8.03074 4.45317 8.3064L7.86776 12.0147C7.92961 12.082 8.00443 12.136 8.08771 12.1736C8.17099 12.2111 8.26101 12.2315 8.35235 12.2334C8.35731 12.2336 8.36209 12.2336 8.36683 12.2336C8.54636 12.2335 8.71855 12.1624 8.84577 12.0357L17.484 3.42018C17.7494 3.15563 17.7499 2.72598 17.4853 2.46073Z"
                     fill="#0d7f7a" />
                    <path
                   d="M17.3216 8.32159C16.9469 8.32159 16.6432 8.62527 16.6432 9C16.6432 13.2146 13.2146 16.6432 9 16.6432C4.78561 16.6432 1.35679 13.2146 1.35679 9C1.35679 4.78561 4.78561 1.35679 9 1.35679C9.3747 1.35679 9.67841 1.05311 9.67841 0.67841C9.67841 0.30368 9.3747 0 9 0C4.03734 0 0 4.03734 0 9C0 13.9624 4.03734 18 9 18C13.9624 18 18 13.9624 18 9C18 8.6253 17.6963 8.32159 17.3216 8.32159Z"
                     fill="#0d7f7a" />
              </g>
          </svg>
          ${Activity}
        </p>`).join('')}
    `
    : "";



  const canvasData = {
    id: project.id,
    name: project.name,
    sliderImage: project.sliderImage,
    goal: project.goal,
    raised: project.raised,
    progress: project.progress,
    urgentNeeds: project.urgentNeeds // pass needs to canvas
  };
  window.currentProjectData = canvasData; // Store globally for safer access

  // Generate Urgent Need HTML using global utility
  const urgentSectionHtml = UrgentNeeds.generateSectionHtml(project);

  // Build full HTML
  const html = `
      <div class="row g-4">
        <div class="col-lg-8 order-1 order-lg-1">
          <div class="blog__item blog-single__left-item shadow-none">
            <div id="carouselExample" class="carousel slide">
              <div class="carousel-indicators">${indicators}</div>
              <div class="carousel-inner">${slides}</div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <i class="fa-solid fa-angle-left"></i>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <i class="fa-solid fa-angle-right"></i>
                <span class="visually-hidden">Next</span>
              </button>
            </div>

            <div class="progress-area px-4 pb-4 pt-35 bor border-top-0">
              <div class="progress__item">
                <div class="progress__content" style="width: ${project.progress || 0}%;"><span>${project.progress || 0}%</span></div>
              </div>
              <div class="progress__goal mt-15">
                <h6><span>${i18next.t("projects.goal")}</span> <span>${project.goal || ''}</span></h6>
                <h6><span>${i18next.t("projects.raised")}</span> <span>${project.raised || ''}</span></h6>
              </div>
               <!-- Urgent Needs Section -->
              ${urgentSectionHtml}
            </div>

            <div class="blog__content p-0">
              <h4 class="mt-20 mb-20 fs-30">${project.name}</h4>
              <p class="mb-20 mt-20">${project.description || ''}</p>
              

              <div class="row">${extraImages}</div>
              
             

              <div class="row">${projectActivities}</div>
            </div>

            <div class="btn-two d-none d-lg-inline-block mt-30">
                <span class=" btn-circle">
               </span>
             <a class="btn-inner"
             role = "button"
             id = "donate-btn"
             data-bs-toggle="offcanvas" 
              data-bs-target="#offcanvasRight"
              onclick = "UrgentNeeds.processDonate(window.currentProjectData)"
             >
              <span class="btn-text" data-i18n="button.donate">
                 ${i18next.t("button.donate")}
              </span>
               </a>
           </div>
          </div>
        </div>

        <div class="col-lg-4 order-2 order-lg-2">
          <div class="blog-single__right-item">
            <div class="item shadow">
              <h5 class="title">${i18next.t("projects.projectDomain")}</h5>
              <ul class="single-post">
                <li>
                ${project.domainLogo != "" ? `<img src=${project.domainLogo} alt="image">` : ""}
                  
                  <div class="con">
                    <h6><a href=${project.domainUrl} class="primary-hover">${project.domain}</a></h6>
                  </div>
                </li>
              </ul>
            </div>

            <div class="item shadow">
              <h5 class="title">${i18next.t("button.joinUs")}</h5>
              <div class="btn-two gradiant-color">
                <span class="btn-circle"></span>
                <a href="volunteer-form.php" class="btn-inner">
                  <span class="btn-text">${i18next.t("button.becomeVolunteer")}</span>
                </a>
              </div>
              
            </div>
          </div>
        </div>
      </div>
    `;

  // Inject HTML into container
  document.getElementById('project-detail-container').innerHTML = html;
}
