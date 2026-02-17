
function loadDomainDetail() {
  // Get the project id from URL
  const urlParams = new URLSearchParams(window.location.search);
  const domainName = urlParams.get('id');

  if (!domainName) return;

  // Get projects from i18next
  const domains = i18next.t("domains", { returnObjects: true });


  if (!Array.isArray(domains.list)) return;

  const domain = domains.list?.find(d => d.id === domainName);
  console.log(domain)
  if (!domain) return;

  const logo = domain.logo;
  const projects = domain.Project?.list || [];
  const activ = domain.activites?.list || [];



  const svgIcon = `<svg class="me-1" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
  <g clip-path="url(#clip0_20_5)">
    <path d="M17.4853 2.46073C17.2205 2.19547 16.7909 2.19502 16.5261 2.4596L8.38765 10.5765L5.45133 7.38742C5.1976 7.112 4.76863 7.09415 4.49276 7.34783C4.2171 7.60156 4.19945 8.03074 4.45317 8.3064L7.86776 12.0147C7.92961 12.082 8.00443 12.136 8.08771 12.1736C8.17099 12.2111 8.26101 12.2315 8.35235 12.2334C8.35731 12.2336 8.36209 12.2336 8.36683 12.2336C8.54636 12.2335 8.71855 12.1624 8.84577 12.0357L17.484 3.42018C17.7494 3.15563 17.7499 2.72598 17.4853 2.46073Z" fill="#0d7f7a"/>
    <path d="M17.3216 8.32159C16.9469 8.32159 16.6432 8.62527 16.6432 9C16.6432 13.2146 13.2146 16.6432 9 16.6432C4.78561 16.6432 1.35679 13.2146 1.35679 9C1.35679 4.78561 4.78561 1.35679 9 1.35679C9.3747 1.35679 9.67841 1.05311 9.67841 0.67841C9.67841 0.30368 9.3747 0 9 0C4.03734 0 0 4.03734 0 9C0 13.9624 4.03734 18 9 18C13.9624 18 18 13.9624 18 9C18 8.6253 17.6963 8.32159 17.3216 8.32159Z" fill="#0d7f7a"/>
  </g>
</svg>`;

  const domainActivities = activ.length > 0
    ? `<h4 class="mb-20">${domain.activites.heading}</h4>` +
    activ.map(Activity => `<p class="mb-1">${svgIcon}${Activity}</p>`).join('')
    : "";
  const domainProjects = projects.length > 0
    ? projects.map(pro => `
      <p class="primary">
        <a href="${pro.url}" class="primary-color">${pro.name}</a>
      </p>
    `).join('')
    : "<h4>No projects found</h4>";


  // Build full HTML
  const html = `
      <div class="col-lg-8 order-1 order-lg-1">
                        <div class="blog__item blog-single__left-item shadow-none">
                            <div class="image">
                                <img src=${domain.image} alt="image">
                            </div>
                            
                            <div class="blog__content p-0">
                                <h4 class="mt-20 mb-20 fs-30"${domain.name}</h4>
                                <p class="mb-20 mt-20">${domain.description}</p>
                         
                                <div class="row">
                                    ${domainActivities}
                        
                                </div>
                    
                               
                                <div class="btn-two d-none d-lg-inline-block mt-30">
                                    <span class=" btn-circle">
                                    </span>
                                    <a href="donate.php" class="btn-inner">
                                        <span class="btn-text">
                                           ${i18next.t("button.donate")}
                                        </span>
                                    </a>
                                </div>
                             </div>
                         </div>
                    </div>
                       
                    <div class="col-lg-4 order-2 order-lg-2">
                        <div class="blog-single__right-item">
                            
                             <div class="item shadow">
                                <h5 class="title">Domain</h5>
                                <ul class="single-post">
                                    <li>
                                        <img src=${domain.logo} alt="image">
                                        <div class="con">
                                            <h6><a  class="primary-hover">
                                                ${domain.name}</a></h6>
                                          
                                        </div>
                                    </li>
                                   
                                </ul>
                            </div> 
                            <div class="item shadow">
                                <h5 class="title">${domain.Project.heading}</h5>
                                <ul class="single-post">
                                   <li>
                                   <div class="con">
                                   ${domainProjects}
                                   </con>
                                   </li>
                                   
                                </ul>
                            </div> 
                            <div class="item shadow">
                                <h5 class="title">Join Us</h5>
                                <div class="btn-two gradiant-color">
                                    <span class="btn-circle">
                                    </span>
                                    <a href="volunteer-form.php" class="btn-inner">
                                        <span class="btn-text">
                                           ${i18next.t("button.becomeVolunteer")}
                                        </span>
                                    </a>
                                </div>
                                
                            </div>
                        </div>
                    </div>
    `;

  // Inject HTML into container

  // Wait for i18next to initialize
  document.addEventListener('DOMContentLoaded', () => {
    if (i18next.isInitialized) {
      loadDomainDetail();
    } else {
      i18next.on('initialized', loadDomainDetail);
    }

    // Optional: listen for language change
    i18next.on('languageChanged', loadDomainDetail);
  });
  // document.getElementById('project-detail-container').innerHTML = html;
  document.getElementById('domain-detail-container').innerHTML = html;


}

