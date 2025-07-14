<template>
  <div class="my-wrapper bg-plum-plate bg-animation">
    <div>
      <div class="container">
        <div class="row">
          <div
            class="col-md-6 col-lg-6 col-12 text-center text-md-left text-lg-left on-mobile"
          >
            <div class="row align-items-center">
              <a
                href="/"
                class="navbar-brand mx-0"
                style="
                  background-color: white;
                  border-radius: 50%;
                  height: 60px;
                  padding: 0px;
                "
              >
                <img
                  src="assets/web_assets/img/Ogun.png"
                  alt=""
                  class="top-logo"
                  style="height: 100%"
                />
              </a>
              <span class="span-header">GSERA</span>
              <button
                class="navbar-toggler"
                type="button"
                data-toggle="collapse"
                data-target="#navbarCollapse"
                aria-controls="navbarCollapse"
                aria-expanded="false"
                aria-label="Toggle navigation"
              >
                <i class="lni-menu"></i>
              </button>
            </div>
            <div class="my-5 on-mobile">
              <h2 class="my-5">Ogun State Education Revitalisation Agenda</h2>
              <h3 class="pr-4">
                Setting the Gold Standard for the Future of Education in Ogun
                State
              </h3>
              <div class="mt-5">
                <h4 class="text-center mb-3 text-white">
                  You can now verify the validity of your LIN
                </h4>
                <form @submit.prevent="getStudent(form.learners_id)">
                  <div class="input-group mb-3">
                    <input
                      type="text"
                      class="form-control p-4"
                      placeholder="Enter Your LIN"
                      v-model="form.learners_id"
                      required
                    />
                    <div class="input-group-append">
                      <button
                        class="btn btn-primary"
                        v-if="searchLoading"
                        type="submit"
                      >
                        <span class="fa fa-spinner fa-spin"></span>
                      </button>
                      <button class="input-group-text btn-warning" v-else>
                        Verify
                      </button>
                      <!-- <div class="input-group-text">Search</div> -->
                    </div>
                  </div>
                </form>

                <div class="text-center">
                  <a
                    target="_blank"
                    class="btn contact-btn same-text border-0 my-3"
                    href="/approved-schools"
                    >Check List of Approved Private Schools</a
                  >
                </div>
              </div>
            </div>

            <!-- <div class="my-3 on-mobile">
              <h3 class="my-3 text-white digi">
                Digital Platform for Education Revitalisation
              </h3>
              <div class="links">
                <a
                  href="#"
                  class="small-link"
                  @click.prevent="$bvModal.show('central-emis')"
                  >Central EMIS</a
                >
                <span class="stroke">|</span>
                <a
                  href="#"
                  class="small-link"
                  @click.prevent="$bvModal.show('profile-management')"
                  >Profile Management</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('enrollment-management')"
                  >Enrollment Management</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('school-management')"
                  >School Management</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('classroom-management')"
                  >Classroom Management</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('learning-management')"
                  >Learning Management System</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('unified-management')"
                  >Unified Examination Management</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('result-processing')"
                  >Result Processing</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('school-mapping')"
                  >School Location Mapping</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('revenue-collections')"
                  >Revenue Collections Management</a
                >
                <span class="stroke">|</span>
                <a
                  href=""
                  class="small-link"
                  @click.prevent="$bvModal.show('data-analysis')"
                  >Data Collections & Analysis</a
                >
              </div>
            </div> -->
          </div>
          <div class="col-md-1 col-lg-1 col-12"></div>
          <div class="col-md-5 col-lg-5 col-12">
            <div class="link mt-4">
              <inertia-link :href="'/alumni'">
                Alumini Registration</inertia-link
              >
              |
              <inertia-link :href="'/osf2022rfp'"> Downloads</inertia-link> |
              <inertia-link :href="'/edu-analytics'">
                Education Statistics</inertia-link
              >
            </div>
            <b-form @submit.prevent="submit" class="side-form px-4">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="modal-dialog w-100 mx-auto">
                <div class="modal-content">
                  <div class="modal-body px-4">
                    <div class="h5 modal-title text-center">
                      <h4 class="mt-2">
                        <div class="center">
                          <img
                            src="assets/web_assets/img/Ogun.png"
                            alt=""
                            class="top-logo"
                            style="height: 100px"
                          />
                        </div>
                        <p id="dossier" class="my-3">Login to DiPER Account</p>
                        <div class="mb-md-3 mb-2">
                          <span class="single-login mb-4">
                            (Single Login Interface for Teachers, Students and
                            Parents)
                          </span>
                        </div>
                      </h4>
                    </div>
                    <b-form-group
                      id="authEmailInputGroup"
                      label-for="authEmailInput"
                      description=""
                    >
                      <b-form-input
                        id="authEmailInput"
                        type="text"
                        class="p-md-4 my-4"
                        v-model="form.email"
                        required
                        placeholder="Enter email..."
                        :state="
                          errors.email && errors.email.length > 0 ? false : null
                        "
                        aria-describedby="authEmailInputFeedback"
                      ></b-form-input>
                      <b-form-invalid-feedback id="authEmailInputFeedback">
                        {{ errors.email }}
                      </b-form-invalid-feedback>
                    </b-form-group>

                    <b-form-group
                      id="authPasswordInputGroup"
                      label-for="authPasswordInput"
                    >
                      <b-form-input
                        id="authPasswordInput"
                        type="password"
                        v-model="form.password"
                        class="p-md-4 my-4"
                        required
                        :state="
                          errors.password && errors.password.length > 0
                            ? false
                            : null
                        "
                        aria-describedby="authPasswordInputFeedback"
                        placeholder="Enter password..."
                      ></b-form-input>
                      <b-form-invalid-feedback id="authPasswordInputFeedback">
                        {{ errors.password }}
                      </b-form-invalid-feedback>
                    </b-form-group>

                    <b-form-checkbox
                      v-model="form.remember"
                      id="exampleCheck"
                      class="on-mobile"
                    >
                      Keep me logged in
                    </b-form-checkbox>
                    <div class="divider" />
                    <h6 class="mb-0">
                      No account?
                      <inertia-link class="text-primary" :href="route('apply')"
                        >Create Agent / Parent Account</inertia-link
                      >
                    </h6>
                  </div>
                  <div class="modal-footer clearfix">
                    <div class="float-left">
                      <inertia-link
                        class="btn-lg btn btn-link"
                        :href="route('password.request')"
                      >
                        Recover Password
                      </inertia-link>
                    </div>
                    <div class="float-right">
                      <b-button variant="primary" type="submit" size="lg">
                        Login
                      </b-button>
                    </div>
                  </div>
                </div>
                <div class="my-4"></div>
              </div>
            </b-form>
          </div>
          <div class="links mt-4">
            <a
              href="#"
              class="small-link"
              @click.prevent="$bvModal.show('central-emis')"
              >Central EMIS</a
            >
            <span class="stroke">|</span>
            <a
              href="#"
              class="small-link"
              @click.prevent="$bvModal.show('profile-management')"
              >Profile Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('enrollment-management')"
              >Enrollment Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('school-management')"
              >School Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('classroom-management')"
              >Classroom Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('learning-management')"
              >Learning Management System</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('unified-management')"
              >Unified Examination Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('result-processing')"
              >Result Processing</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('school-mapping')"
              >School Location Mapping</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('revenue-collections')"
              >Revenue Collections Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('data-analysis')"
              >Data Collections & Analysis</a
            >
          </div>
        </div>
      </div>
    </div>

    <div class="border-top footer" style="">
      <div class="text-right text-dark font-weight-bold opacity-8 my-2 mx-5">
        Powered by &nbsp;
        <a href="https://edutams.net/" target="_blank">
          <img
            class="img-fluid"
            src="/images/tams@2x.png"
            alt="logo"
            width="120"
          />
        </a>
      </div>
    </div>

    <!-- create Application modal -->
    <b-modal id="bece-card" size="lg" hide-footer title="Bece Info.">
      <div class="main-card card">
        <form @submit.prevent="createAccount">
          <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="card-body">
            <div class="alert alert-danger text-center">
              <h4>Login as SPA to register students for BECE</h4>
            </div>
          </div>
        </form>
      </div>
    </b-modal>

    <!-- ENTREPRENEURSHIP Skill 2022 -->
    <b-modal id="ent_card" size="xl" hide-footer title="PRESS RELEASE">
      <div class="main-card card">
        <div class="card-body"></div>
      </div>
    </b-modal>

    <b-modal id="central-emis" size="xl" hide-footer title="Central Emis">
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Central EMIS provides functionalities for a State-wide and Zonal
            level control of key activities of approved Schools with a Dashboard
            to provide real-time data analytic on distribution of schools,
            teachers and students across the Classes and the Local Government
            Areas of the State.
          </h4>
          <ul class="mx-5 modal-contents my-3 py-3">
            <li>Manage School Approvals & Activation</li>
            <li>Manage Curriculum & Approved Subjects</li>
            <li>Update & Activate Termly School Calendar</li>
            <li>Set & Control User Roles & Permissions</li>
            <li>Real-Time Data Analytics on Schools’ Distributions</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="profile-management"
      size="xl"
      hide-footer
      title="Profile Management"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Profile Manager extends functionalities of the roles and
            permissions to create profile account and provide a level of access
            for Education Officers, Teachers, Learners and Parents. A unique
            Learner Identification Number (LIN) is generated and associated to
            each learner in public and private basic schools to track transfer
            history.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Manage Education Officers’ Profile</li>
            <li>Manage Teachers’ Profile</li>
            <li>Manage Learners’ Profile</li>
            <li>Manage Parents’ Profile</li>
            <li>Generate Learner Identification Number</li>
            <li>Real-Time Data Analytic by Gender & School Category</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="enrollment-management"
      size="xl"
      hide-footer
      title="Enrollment Management"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Enrollment Manager has inter-connected functionalities to manage
            admission of new learners into Primary School category and transfer
            of Learners across Primary and Secondary Schools. It also automates
            the entire process of placing learners from public and private
            Primary Schools into the neighborhood Secondary Schools
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Online Application for Admission into Primary Schools</li>
            <li>Manage Screening Test Application to Flagship Schools</li>
            <li>Manage Placement to Neighborhood Secondary Schools</li>
            <li>Online Application for Inter-School Transfer</li>
            <li>Real-Time Data Analytic on Enrollment by Class</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="school-management"
      size="xl"
      hide-footer
      title="School Management"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The School Manager provides functionalities for the automation of
            key administrative and academic activities in schools and gives
            supervisory access to Education Officers at State and Zonal levels
            to collect and monitor termly learners’ data for further analysis.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Manage Classes & Class Arms in Schools</li>
            <li>Manage Appointment of Principal/Head-Teacher</li>
            <li>Manage Appointment of Class Teachers in Schools</li>
            <li>Manage Allocation of Subject Teachers in Schools</li>
            <li>Manage Learners’ Termly Registration into Classes</li>
            <li>Real-Time Analysis of Learners Per Class Per School</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="classroom-management"
      size="xl"
      hide-footer
      title=" Classroom Management"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Classroom Manager provides functionalities for the appointed
            Class Teacher to access Learners records and digitally perform such
            activities like daily marking of Attendance, termly marking of the
            Psychomotor Register and termly Subjects Registration for individual
            Learner based on the approved Curriculum that is set for the School.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Online Daily Attendance Register</li>
            <li>Online Learners’ Termly Psychomotor Register</li>
            <li>Learners’ Termly Subject Registration</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="learning-management"
      size="xl"
      hide-footer
      title="Learning Management"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Learning Management System provides functionalities for digital
            platforms to standardize Lesson Note for Teachers and expand its
            access to all Learners. It also provides interactive platform for
            Teacher-Learner engagement with mechanism for taking Learners’
            feedback on teaching quality.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Digital Platform for Sharing Subject Lesson Notes</li>
            <li>Digital Platform for Live/Recorded Video Tutorials</li>
            <li>Interactive Platform for Teacher-Learners’ Comments</li>
            <li>Online Platform for Teachers to Set Practice Quiz</li>
            <li>PhET Simulation Platform for STEM Subjects</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="unified-management"
      size="xl"
      hide-footer
      title="Unified Examination"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Unified Examination Management System provides functionalities
            to manage the Registration of JS3 Learners for BECE and the
            distribution of the BECE Scripts to Schools/Teachers; upload of
            scores by individual teacher; automating the processing of the
            results broadsheet and its release to Schools.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Online Platform for BECE Registrations</li>
            <li>Online Platform for CASS Upload by individual School</li>
            <li>Digital Platform for BECE Script Distribution & Tracking</li>
            <li>Online Monitoring Platform for Score Submissions</li>
            <li>Automated Platform for Broadsheet & Summary Sheet</li>
            <li>Personalized BECE Result Dossier for each Learner</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="result-processing"
      size="xl"
      hide-footer
      title="Result Processing Management System"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Result Processing Management System provides platform for
            Subject Teachers to upload scores for Registered Leaners and the
            School Administrators activate the platform to automate the
            computation and processing of the Broadsheet, Summary Sheet with
            each Learner having secured online access to records of termly
            personalized Report-Card/Dossiers
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Online Platform for Uploading C.A & Exam Scores</li>
            <li>Online Platform for CASS Upload by individual School</li>
            <li>Online Platform for Termly Subject Scoresheets</li>
            <li>Manage and Set Score Range and Grades</li>
            <li>Manage and Set Promotion Criteria for each Class</li>
            <li>Process & Export Broadsheet / Summary Sheets</li>
            <li>Online Platform for Accessing Learner’s Dossier</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="school-mapping"
      size="xl"
      hide-footer
      title="School Location Mapping"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The School Location Management and Tracking System provides platform
            for School Administrator to take geo-location of the School premise
            on the Google Map and provide location information to Education
            Officers at the State and Zonal levels.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Online Platform to capture & Store Geo-Location data</li>
            <li>Digital Platform to Upload and Attach Pictures to School</li>
            <li>Online Platform to Show School Location on Google Map</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="data-analysis"
      size="xl"
      hide-footer
      title=" Revenue Collections Management"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Data Collection Management System provides platform for each
            School Administrator to collect and submit vital data on
            infrastructure and facilities in the School. The data is analyzed
            across Schools and Zones and is made accessible for download to
            Education Officers at the State and Zonal levels.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Online Infrastructure Data Collection Form</li>
            <li>Online Platform to Downloading Analyzed Data by Zones</li>
            <li>Online Platform for Monitoring Infrastructure Distribution</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="revenue-collections"
      size="xl"
      hide-footer
      title="Revenue Collections Management"
    >
      <div class="main-card card">
        <div class="card-body">
          <h4 class="h5 modal-head">
            The Revenue Collection Management System provides payment gateway
            integration in all modules with paid services like the Screening
            Test, Transfer Form and BECE Registration Applications etc. The
            payment system ensures that all revenue collection is processed
            online, and settlement is made directly to the Government coffer
            with real-time revenue report.
          </h4>
          <ul class="mx-5 modal-contents my-3">
            <li>Online Payment Gateway Integration</li>
            <li>Online Payment History and Receipt</li>
            <li>Real-Time Transaction & Revenue Report</li>
          </ul>
        </div>
      </div>
    </b-modal>
    <b-modal
      id="view-student"
      size="lg"
      hide-footer
      :title="'View  Student Details (' + form.learners_id + ')'"
    >
      <div v-if="details">
        <div class="row">
          <div class="col-md-3">
            <img :src="details.image" alt="" class="w-100" />
          </div>
          <div class="col-md-9">
            <table class="table table-bordered table-sm">
              <tr>
                <th>Fullname</th>
                <th>
                  {{
                    details.lname + " " + details.fname + " " + details.mname
                  }}
                </th>
              </tr>
              <tr>
                <th>Class</th>
                <th>{{ details.class_name }}</th>
              </tr>

              <tr>
                <th>School Name</th>
                <th>
                  {{ details.school_name }} <b>({{ details.school_code }})</b>
                </th>
              </tr>
              <tr>
                <th>School Status</th>
                <th>
                  {{
                    details.approval_status == "ineligible"
                      ? "Not-Approved"
                      : "Approved"
                  }}
                </th>
              </tr>
              <tr>
                <th>Gender</th>
                <th>{{ details.sex }}</th>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
export default {
  components: {
    VueElementLoading,
  },
  props: {
    errors: Object,
  },
  data() {
    return {
      form: {
        remember: null,
        fname: null,
        lname: null,
        mname: null,
        email: null,
        password: null,
        password_confirmation: null,
      },
      loading: false,
      searchLoading: false,
      form_status: false,
      details: {},
    };
  },
  methods: {
    async submit() {
      this.loading = true;
      await this.$inertia.post(route("login"), this.form);
      this.loading = false;
    },

    getStudent(leaners_id) {
      this.details = {};
      this.searchLoading = true;
      axios
        .get(route("getApplicantDetails", { leaners_id }))
        .then((res) => {
          this.details = res.data;
          this.form.lname = res.data.lname;
          this.form.mname = res.data.mname;
          this.form.fname = res.data.fname;
          this.form.gender = res.data.sex;
          this.form.dob = res.data.dob;
          this.form.image = res.data.image;
          this.form.admission_id = this.admission_id;
          this.form.address = res.data.address;
          this.form.prev_sch_name = res.data.school_name;
          this.form.prev_sch_id = res.data.school_id;
          this.form.prev_sch_lga_id = res.data.state_lga_id;
          this.form.prev_sch_head_teacher = res.data.prev_sch_head_teacher;
          this.form.prev_sch_address = res.data.school_address;
          this.form.prev_sch_category = res.data.school_category;
          this.$bvModal.show("view-student");
        })
        .catch((err) => {
          toastr.error(
            "User with the id " + leaners_id + " does not exist",
            "Ooops!!!"
          );
        })
        .finally(() => {
          this.searchLoading = false;
        });
    },

    switchForm() {
      this.form_status = !this.form_status;
    },
    async register() {
      this.loading = true;
      await this.$inertia.post(route("register_agent"), this.form);
      this.loading = false;
    },
  },
};
</script>

<style lang="scss" scoped>
.contact-btn {
  // width: 200px !important;
  padding: 1rem !important;
  color: white !important;
  font-size: 19px !important;
  background: #c3b615;
  // width: 100% !important;
  margin: 10px;
}
.my-wrapper {
  height: 100vh;
}
#wrapper {
  // background-image: linear-gradient(180deg, #4cd137 70%, #4cd137 100%) !important;
}
.span-header {
  font-family: sans-serif;
  font-size: 70px;
  font-weight: 700;
  color: black;
  -webkit-text-stroke-width: 2px;
  -webkit-text-stroke-color: white;
  -webkit-text-fill-color: black;
  text-shadow: 3px 3px 5px grey;
}
.footer {
  background: #cbd2d9;
  width: 100%;
  bottom: 0%;
  position: fixed;
}
.my-btn {
  border: 4px solid white;
  padding: 10px;
  background: #d5cf0f;
  color: black;
  border-radius: 5px;
  font-size: 15px;
  font-weight: 600;
  width: 100%;
}
.my-btn:hover {
  background: #8f8a0a;
  color: white;
}

#dossier {
  font-family: sans-serif;
  font-size: 24px;
  font-weight: 700;
}
.single-login {
  font-size: 10px !important;
  font-weight: 600;
}
.side-form {
  margin-top: 70px;
}
.show-mobile {
  display: none;
}
h2 {
  font-size: 3rem !important;
  font-weight: 700;
  color: #ffffff;
}
h3 {
  font-size: 2rem !important;
  font-weight: 700;
  color: #ffec0d;
}
.digi {
  font-size: 25px !important;
  font-weight: 700;
}
.stroke {
  color: black;
}
.links {
  font-size: 20px;
  color: #fff;
}
.small-link {
  color: #fff !important;
}
.link {
  color: black !important;
  font-size: 18px;
  margin-top: 10px;
  // margin-left: 100px !important;
}
.link a {
  color: black !important;
}
.modal-contents {
  font-size: 17px;
}
li {
  line-height: 2.5 !important;
}
.modal-head {
  line-height: 1.5 !important;
}
.on-lgscreen {
  display: none;
}
@media only screen and (max-width: 976px) {
  #dossier {
    font-family: sans-serif;
    font-size: 15px;
    font-weight: 600;
  }
  .side-form {
    margin-top: -5px;
  }
  .my-wrapper {
    height: 100% !important;
  }
  .single-login {
    font-size: 8px !important;
    font-weight: 600;
  }
  .on-mobile {
    display: none;
  }
  .on-lgscreen {
    display: block;
  }
  .show-mobile {
    display: block;
  }
  h2 {
    font-size: 1.4rem !important;
    font-weight: 600;
    text-align: center;
  }
  .my-btn {
    border: 2px solid white;
    padding: 3px 2px;
    background: #d5cf0f;
    color: black;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 500;
    width: 100%;
  }
  .links {
    text-align: center;
  }
  h3 {
    font-size: 1.5rem !important;
    font-weight: 600;
    color: white;
  }
  .link {
    margin-left: 15px !important;
    margin-top: 20px;
    margin-bottom: 20px;
    text-align: center;
  }
  .digi {
    font-size: 23px !important;
    font-weight: 700;
    text-align: center;
  }
}
</style>
