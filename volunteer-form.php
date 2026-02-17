<?php
include 'head.php';
?>

<body>


    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
            <path
                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
        </symbol>
    </svg>

    <!-- Preloader area start -->
    <div id="loading">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <div class="loading-icon text-center d-flex flex-column align-items-center justify-content-center">
                    <img class="loading-logo" src="assets/images/logo/logo-t.png" alt="icon">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader area end -->



    <!-- Header area start here -->
    <?php include 'header.php'; ?>
    <!-- Header area end here -->



    <main>
        <!-- Page banner area start here -->
        <section class="banner__inner-page bg-image pt-160 pb-160 bg-image"
            data-background="assets/images/banner/about-banner2.jpg">
            <div class="container">
                <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms"
                    data-i18n="volunteerPage.title">Join As Volunteer</h2>
                <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <a href="index.php" data-i18n="pages.home">Home</a><i
                        class="fa-regular fa-angles-right mx-2"></i><span data-i18n="pages.volunteers">Volunteers</span>
                </div>
            </div>
        </section>
        <!-- Page banner area end here -->

        <!-- Blog single area start here -->
        <section class="blog-single-area pt-35 pb-120">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-12">
                        <!-- success messsage alert -->
                        <div id="success-response">

                        </div>

                        <!-- Display Error Message -->
                        <div id="error-response">

                        </div>

                        <h3 class="fw-700 p-4" data-i18n="volunteerPage.formTitle">Volunteers Form</h3>
                        <div class="blog-single__review shadow p-4">

                            <div class="contact__form">
                                <form action="" id="myForm" method="POST" class="needs-validation" novalidate>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <label for="name"><span data-i18n="volunteerPage.form.fullName">Full
                                                    Name</span><span class="text-danger">*</span></label>
                                            <input id="name" class="bg-transparent bor" type="text" name="name"
                                                data-i18n-placeholder="volunteerPage.form.fullNamePlaceholder" required>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="phone"><span data-i18n="volunteerPage.form.phone">Phone
                                                    Number</span><span class="text-danger">*</span></label>
                                            <input class="bg-transparent bor" id="phone" type="text" name="phone"
                                                data-i18n-placeholder="volunteerPage.form.phonePlaceholder"
                                                pattern="^(\+|00)[0-9]{1,3}[0-9]{4,14}(?:x.+)?$" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <label for="WhatsApp" data-i18n="volunteerPage.form.WhatsAppNumber">WhatsApp
                                                Number</label>
                                            <input id="WhatsApp" class="bg-transparent bor" type="text" name="whatsapp"
                                                data-i18n-placeholder="volunteerPage.form.whatsAppPlaceholder"
                                                pattern="^(\+|00)[0-9]{1,3}[0-9]{4,14}(?:x.+)?$">
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="email"><span data-i18n="volunteerPage.form.email">Email
                                                    Address</span><span class="text-danger">*</span></label>
                                            <input id="email" class="bg-transparent bor" type="email" name="email"
                                                data-i18n-placeholder="volunteerPage.form.emailPlaceholder" required>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 col-sm-12">
                                            <label for="country"><span data-i18n="volunteerPage.form.country">Current
                                                    Country</span><span class="text-danger">*</span></label>
                                            <input id="country" class="bg-transparent bor" type="text" name="country"
                                                data-i18n-placeholder="volunteerPage.form.countryPlaceholder" required>
                                        </div>
                                        <div class="col-md-3 col-sm-12">
                                            <label for="state"><span
                                                    data-i18n="volunteerPage.form.city">State</span><span
                                                    class="text-danger">*</span></label>
                                            <input id="state" class="bg-transparent bor" type="text" name="state"
                                                data-i18n-placeholder="volunteerPage.form.cityPlaceholder" required>
                                        </div>

                                        <div class="col-md-6 col-sm-12">
                                            <label for="age"><span
                                                    data-i18n="volunteerPage.form.age.label">Age</span><span
                                                    class="text-danger">*</span></label>
                                            <select class="bg-transparent bor list nice-select" id="age" name="age"
                                                required>
                                                <option value="less-18" data-i18n="volunteerPage.form.age.options.0">
                                                    Less Than 18</option>
                                                <option value="18-25" data-i18n="volunteerPage.form.age.options.1">18 to
                                                    25</option>
                                                <option value="26-30" data-i18n="volunteerPage.form.age.options.2">26 to
                                                    30</option>
                                                <option value="31-35" data-i18n="volunteerPage.form.age.options.3">31 to
                                                    35</option>
                                                <option value="more-36" data-i18n="volunteerPage.form.age.options.4">
                                                    More Than 36</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6 col-sm-12">
                                            <label for="gender">
                                                <span data-i18n="volunteerPage.form.gender.label">Gender</span><span
                                                    class="text-danger">*</span></label>
                                            <select class="bg-transparent bor list nice-select" id="gender"
                                                name="gender" required>
                                                <option value="female" data-i18n="volunteerPage.form.gender.options.0">
                                                    Female</option>
                                                <option value="male" data-i18n="volunteerPage.form.gender.options.1">
                                                    Male</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="job" data-i18n="volunteerPage.form.job">Current Job</label>
                                            <input id="job" class="bg-transparent bor" type="text" name="job"
                                                data-i18n-placeholder="volunteerPage.form.jobPlaceholder">
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6 col-sm-12">
                                            <label for="team"><span data-i18n="volunteerPage.form.team.lable">In which
                                                    office
                                                    would you like to participate?</span><span
                                                    class="text-danger">*</span></label>
                                            <select class="bg-transparent bor list nice-select" id="team-list"
                                                onchange="listChanged()" required name="team">
                                                <option data-i18n="volunteerPage.form.team.tamePlaceholder" disabled>
                                                    Select your Team</option>
                                                <option value="media-team"
                                                    data-i18n="volunteerPage.form.team.options.media.lable">Media
                                                </option>
                                                <option value="humanResources-team"
                                                    data-i18n="volunteerPage.form.team.options.HR.lable">Human Resources
                                                </option>
                                                <option value="finance-team"
                                                    data-i18n="volunteerPage.form.team.options.finance.lable">Finance
                                                </option>
                                                <option value="projects-team"
                                                    data-i18n="volunteerPage.form.team.options.projects.lable">Projects
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="skills" data-i18n="volunteerPage.form.skills"> what skill you
                                                are good at</label>

                                            <!-- select 1 meadia team -->
                                            <select class="bg-transparent bor list nice-select" id="media-team"
                                                name="media-team-skills">

                                                <option value="design"
                                                    data-i18n="volunteerPage.form.team.options.media.skills.0">Design
                                                </option>
                                                <option value="photography"
                                                    data-i18n="volunteerPage.form.team.options.media.skills.1">
                                                    Photography</option>
                                                <option value="marketing"
                                                    data-i18n="volunteerPage.form.team.options.media.skills.2">
                                                    Marketing</option>
                                                <option value="speaking"
                                                    data-i18n="volunteerPage.form.team.options.media.skills.3"> speaking
                                                </option>
                                            </select>
                                            <!-- select 2 humen-resource-team -->
                                            <select class="bg-transparent list nice-select bor d-none"
                                                id="humanResources-team" name="humanResources-team-skills">

                                                <option value="membership"
                                                    data-i18n="volunteerPage.form.team.options.HR.skills.0">Membership
                                                </option>
                                                <option value="training"
                                                    data-i18n="volunteerPage.form.team.options.HR.skills.1">Training
                                                </option>
                                            </select>

                                            <!-- select 3  finance team -->
                                            <select class="bg-transparent bor list nice-select d-none" id="finance-team"
                                                name="finance-team-skills">

                                                <option value="collection"
                                                    data-i18n="volunteerPage.form.team.options.finance.skills.0">
                                                    Collection</option>
                                                <option value="Purchases"
                                                    data-i18n="volunteerPage.form.team.options.finance.skills.1">
                                                    Purchases</option>
                                            </select>
                                            <!-- select 4 -->
                                            <select class="bg-transparent bor list nice-select d-none"
                                                id="projects-team" name="projects-team-skills">

                                                <option value="Graphic-Design"
                                                    data-i18n="volunteerPage.form.team.options.projects.skills.0">
                                                    Graphic Design</option>
                                                <option value="Content-Writing"
                                                    data-i18n="volunteerPage.form.team.options.projects.skills.1">
                                                    Content Writing</option>
                                                <option value="Photography"
                                                    data-i18n="volunteerPage.form.team.options.projects.skills.2">
                                                    Photography</option>
                                                <option value="Electronic-Publishing"
                                                    data-i18n="volunteerPage.form.team.options.projects.skills.3">
                                                    Electronic Publishing</option>
                                                <option value="Field-Work"
                                                    data-i18n="volunteerPage.form.team.options.projects.skills.4">Field
                                                    Work</option>
                                                <option value="Fundraising"
                                                    data-i18n="volunteerPage.form.team.options.projects.skills.5">
                                                    Fundraising</option>

                                            </select>

                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <label for="more-skills" data-i18n="volunteerPage.form.moreSkills">Mention
                                                Another Skills you are good at</label>
                                            <input id="more-skills" name="more-skills" class="bg-transparent bor"
                                                type="text"
                                                data-i18n-placeholder="volunteerPage.form.moreSkillsPlaceholder">

                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="type" class="d-block">
                                                <span data-i18n="volunteerPage.form.volunteerType.lable">Volunteering
                                                    type</span><span class="text-danger">*</span></label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" id="type1" type="radio" name="type"
                                                    value="Permanent Volunteer" autocomplete="off" name="permanent"
                                                    required>
                                                <label class="form-check-label" for="type1"
                                                    data-i18n="volunteerPage.form.volunteerType.typeList.0">
                                                    Permanent Volunteer
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="radio" id="type2" name="type"
                                                    value="per-project" autocomplete="off">
                                                <label class="form-check-label" for="type2"
                                                    data-i18n="volunteerPage.form.volunteerType.typeList.1">
                                                    Per Project
                                                </label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <label for="domain"><span
                                                    data-i18n="volunteerPage.form.domains.label">Working
                                                    Domain</span><span class="text-danger">*</span></label>
                                            <select class="bg-transparent list nice-select bor" id="domain"
                                                name="domain" required>
                                                <option value="data-collection"
                                                    data-i18n="volunteerPage.form.domains.optionList.0">Data Collection
                                                </option>
                                                <option value="Fundraising"
                                                    data-i18n="volunteerPage.form.domains.optionList.1">Fundraising
                                                </option>
                                                <option value="survey"
                                                    data-i18n="volunteerPage.form.domains.optionList.2">Field survey
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="days" class="d-block">
                                                <span data-i18n="volunteerPage.form.days.label">What days are you
                                                    available to
                                                    volunteer?</span><span class="text-danger">*</span></label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" id="sat" type="checkbox"
                                                    name="days[]" value="sat">
                                                <label class="form-check-label" for="sat"
                                                    data-i18n="volunteerPage.form.days.daysList.0">
                                                    Sat
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" id="sun" type="checkbox"
                                                    name="days[]" value="sun">
                                                <label class="form-check-label" for="sun"
                                                    data-i18n="volunteerPage.form.days.daysList.1">
                                                    Sun
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="checkbox" id="mon"
                                                    name="days[]" value="mon">
                                                <label class="form-check-label" for="mon"
                                                    data-i18n="volunteerPage.form.days.daysList.2">
                                                    Mon
                                                </label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="checkbox" id="tue"
                                                    name="days[]" value="tue">
                                                <label class="form-check-label" for="tue"
                                                    data-i18n="volunteerPage.form.days.daysList.3">
                                                    Tues
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="checkbox" id="wed"
                                                    name="days[]" value="wed">
                                                <label class="form-check-label" for="wed"
                                                    data-i18n="volunteerPage.form.days.daysList.4">
                                                    Wed
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="checkbox" id="thr"
                                                    name="days[]" value="thr">
                                                <label class="form-check-label" for="thr"
                                                    data-i18n="volunteerPage.form.days.daysList.5">
                                                    Thr
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="checkbox" id="fri"
                                                    name="days[]" value="fri">
                                                <label class="form-check-label" for="fri"
                                                    data-i18n="volunteerPage.form.days.daysList.6">
                                                    Fri
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <label for="workingType" class="d-block">
                                                <span data-i18n="volunteerPage.form.workingType.label">Do you prefer to
                                                    participate remotely or on-site?</span><span
                                                    class="text-danger">*</span></label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" id="onsite" type="radio"
                                                    name="workingType" autocomplete="off" value="onsite">
                                                <label class="form-check-label" for="onsite"
                                                    data-i18n="volunteerPage.form.workingType.options.0">
                                                    On-site
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="radio" id="online"
                                                    name="workingType" value="online" autocomplete="off">
                                                <label class="form-check-label" for="online"
                                                    data-i18n="volunteerPage.form.workingType.options.1">
                                                    Online
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input bor" type="radio" id="both"
                                                    name="workingType" value="online-and-offline" autocomplete="off">
                                                <label class="form-check-label" for="both"
                                                    data-i18n="volunteerPage.form.workingType.options.2">
                                                    Both
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="hear" data-i18n="volunteerPage.form.hearing.label">How did you
                                                hear about Fihum Kheesr</label>
                                            <select class="bg-transparent bor list nice-select" id="hear"
                                                name="hearing">
                                                <option value="socialMedia"
                                                    data-i18n="volunteerPage.form.hearing.options.0">Social Media
                                                </option>
                                                <option value="freinds"
                                                    data-i18n="volunteerPage.form.hearing.options.1">Friends</option>
                                                <option value="other" data-i18n="volunteerPage.form.hearing.options.2">
                                                    Othes</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6 col-sm-12">
                                            <label for="suggestions" data-i18n="volunteerPage.form.suggestions">Do you
                                                have any suggestions for the organization?</label>
                                            <input id="suggestions" class="bg-transparent bor" type="text"
                                                name="suggest">
                                        </div>

                                    </div>


                                    <div class="btn-two">
                                        <span class="btn-circle">
                                        </span>
                                        <button class="btn-inner" type="submit">
                                            <span class="btn-text" data-i18n="volunteerPage.form.send">
                                                Register Now
                                            </span>
                                        </button>
                                    </div>
                                </form>




                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- Blog single area end here -->
    </main>

    <!-- Footer area start here -->

    <?php
    $excludeNiceSelect = true;
    include 'script.php';
    ?>
    <!-- Footer area end here -->
    <!-- validation -->
    <script src="assets/js/validation.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            console.log("inside function")
            $('#myForm').on('submit', function (e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                    $(this).addClass('was-validated');
                    // Scroll to first invalid field
                    const firstInvalid = this.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }

                e.preventDefault(); // Prevent the default form submission
                const formData = $(this).serialize(); // Serialize form data

                $.ajax({
                    url: 'submit-volunteer.php', // PHP file to process the form
                    type: 'POST',
                    data: formData,
                    dataType: 'json', // Force JSON response
                    success: function (response) {
                        console.log('Server response:', response);

                        // Safe message retrieval
                        let successMsg = "Application Sent Successfully";
                        let errorMsg = "Something went wrong, please try again.";

                        try {
                            if (typeof i18next !== 'undefined') {
                                successMsg = i18next.t('volunteerPage.form.successMessage') || successMsg;
                                errorMsg = i18next.t('volunteerPage.form.errorMessage') || errorMsg;
                            }
                        } catch (e) {
                            console.warn("Translation failed, using default messages", e);
                        }

                        if (response.status === "success") {
                            Swal.fire({
                                icon: 'success',
                                title: successMsg,
                                showConfirmButton: false,
                                timer: 2000
                            });
                            $('#myForm')[0].reset();
                            $('#myForm').removeClass('was-validated');

                            // Clear error response container if it still exists
                            $('#error-response').html('');
                        } else {
                            // Show specific debug info if available and useful, otherwise generic error
                            let debugInfo = response.message || (response.debug ? response.debug : "");

                            // Check for specific duplicate error
                            if (response.code === 'DUPLICATE_ENTRY') {
                                try {
                                    if (typeof i18next !== 'undefined') {
                                        // You might need to add this key to your translation JSON, or hardcode a fallback for now
                                        errorMsg = i18next.t('volunteerPage.form.duplicateMessage') || "This email or phone number is already registered.";
                                    } else {
                                        errorMsg = "This email or phone number is already registered.";
                                    }
                                } catch (e) {
                                    errorMsg = "This email or phone number is already registered.";
                                }
                                // Don't show debug info for duplicates, the message is clear
                                debugInfo = "";
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: errorMsg,
                                footer: debugInfo ? '<small>(' + debugInfo + ')</small>' : ''
                            });

                            $('#success-response').html('');
                        }

                        // Scroll to top regardless of success or error
                        $('html, body').animate({ scrollTop: 0 }, 'smooth');
                        // Fallback for some browsers if animate doesn't work well
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    },
                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                        console.log("Response Text:", xhr.responseText);

                        let errorMsg = "Connection failed. Please check your internet or try again.";
                        try {
                            if (typeof i18next !== 'undefined') {
                                errorMsg = i18next.t('volunteerPage.form.errorMessage') || errorMsg;
                            }
                        } catch (e) { }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });

                        $('#success-response').html('');
                        $('#error-response').html('');

                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
</body>

</html>