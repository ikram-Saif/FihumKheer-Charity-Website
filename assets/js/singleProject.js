async function loadProjects() {
  const projects = i18next.t("projects.projectsList", { returnObjects: true });
  const swiperWrapper = document.getElementById("projects-swiper");

  swiperWrapper.innerHTML = ""; // clear existing slides

  projects.forEach((project) => {

    const slide = `
      <div class="swiper-slide">
        <div class="cause__item">
          <div class="cause__image image">
            <img src="${project.sliderImage}" alt="${project.name}">
            
            ${UrgentNeeds.generateRibbonAndOverlayHtml(project)}
          </div>
          <div class="cause__content">
            <h4 class="mb-4 mt-20">
              <a href="project.php?id=${project.id}" class="primary-hover project-link" id="project-name-${project.id}" 
             '>
                ${project.name}
              </a>
            </h4>
            
           

            <div class="progress-area">
              <div class="progress__item">
                <div class="progress__content" style="width: ${project.progress}%;"><span>${project.progress}%</span></div>
              </div>
              <div class="progress__goal mt-15">
                <h6><span>${i18next.t("projects.goal")}</span> <span>${project.goal}</span></h6>
                <h6><span>${i18next.t("projects.raised")}</span> <span>${project.raised}</span></h6>
              </div>

              <a 
                href="#"
                role="button"
                class="donate-btn btn-inner mt-20"
                id="donate-btn-slide-${project.id}"
                data-project-id="${project.id}"
                data-bs-toggle="offcanvas" 
                data-bs-target="#offcanvasRight"
              >
                ${i18next.t("button.donate")}
              </a>
            </div>
          </div>
        </div>
      </div>`;

    swiperWrapper.insertAdjacentHTML("beforeend", slide);
  });

}


