<template>
  <div class="my-wrapper bg-plum-plate bg-animation">
    <div class="container">
      <transition name="fade" mode="out-in">
        <div class="row">
          <div class="col-sm-12">
            <div class="mb-3 card p-0">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i
                    class="header-icon lnr-dice mr-3 text-muted opacity-6"
                    style="text-transform: uppercase"
                  >
                  </i>
                  <!-- SCHOOL ALUMNI REGISTRATION FORM -->
                </div>
              </div>
              <div class="card-body">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="row mb-3">
                  <div class="col-sm-1">
                    <div class="logo">
                      <img
                        src="https://ogsera.ogunstate.gov.ng/assets/web_assets/img/Ogun.png"
                        alt=""
                        height="120px"
                      />
                    </div>
                  </div>
                  <div class="col-sm-11">
                    <div class="first-text text-center">
                      <h3 style="color: green; font-weight: bold">
                        MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                      </h3>
                      <p class="others">SCHOOL ALUMNI REGISTRATION FORM</p>
                    </div>
                  </div>
                </div>
                <section>
                  <h5>A. GENERAL INFROMATION</h5>
                  <p>
                    Please note that this form is particularly meant for Alumni
                    of schools.
                  </p>
                  <p>
                    Ensure that you enter your school information and other
                    available options to allow us capture our requirement
                  </p>
                  <p>
                    We are to give full, correct and detailed information where
                    necessary. Otherwise, the Registration will be invalid.
                  </p>
                  <br />
                  <p>Thank you</p>
                </section>

                <form @submit.prevent="submitApplication">
                  <section>
                    <h5>B. PERSONAL INFORMATION</h5>
                    <div class="">
                      <div class="card-header">
                        <div
                          class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                          <i
                            class="header-icon lnr-dice mr-3 text-muted opacity-6"
                          >
                          </i>
                          Personal Information
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-sm-12">
                            <div class="row">
                              <div class="col-sm-2 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Title</span>
                                  </div>
                                  <select
                                    class="form-control custom-select"
                                    v-model="form.title"
                                    required
                                  >
                                    <option value="">-- choose --</option>
                                    <option value="Mr">Mr</option>
                                    <option value="Mrs">Mrs</option>
                                    <option value="Dr">Dr</option>
                                    <option value="Prof">Prof</option>
                                    <option value="Engr">Engr</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-5 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text"
                                      >Surname</span
                                    >
                                  </div>
                                  <input
                                    type="text"
                                    class="form-control"
                                    v-model="form.lname"
                                    required
                                  />
                                </div>
                              </div>
                              <div class="col-sm-5 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text"
                                      >First Name</span
                                    >
                                  </div>
                                  <input
                                    type="text"
                                    class="form-control"
                                    v-model="form.fname"
                                    required
                                  />
                                </div>
                              </div>
                              <div class="col-sm-6 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text"
                                      >Middle Name</span
                                    >
                                  </div>
                                  <input
                                    type="text"
                                    class="form-control"
                                    v-model="form.mname"
                                    required
                                  />
                                </div>
                              </div>
                              <div class="col-sm-6 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Email</span>
                                  </div>
                                  <input
                                    type="email"
                                    class="form-control"
                                    v-model="form.email"
                                    required
                                  />
                                </div>
                              </div>
                              <div class="col-sm-6 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Phone</span>
                                  </div>
                                  <input
                                    type="text"
                                    class="form-control"
                                    v-model="form.phone"
                                    required
                                  />
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Gender</span>
                                  </div>
                                  <select
                                    class="form-control custom-select"
                                    v-model="form.gender"
                                    required
                                  >
                                    <option value="">-- choose --</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text"
                                      >State of Origin</span
                                    >
                                  </div>
                                  <select
                                    class="form-control custom-select"
                                    v-model="stOrigin"
                                    required
                                    @change="fetchLgaOrigin(stOrigin)"
                                  >
                                    <option value="">-- choose --</option>
                                    <option
                                      v-for="state in states"
                                      :key="state.id"
                                      :value="state.id"
                                    >
                                      {{ state.stname }}
                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span
                                      class="input-group-text"
                                      v-if="lgaLoading == true"
                                    >
                                      <i
                                        class="fa fa-spinner fa-pulse fa-1x"
                                      ></i>
                                    </span>
                                    <span class="input-group-text" v-else
                                      >L.G.A Of Origin</span
                                    >
                                  </div>
                                  <select
                                    class="form-control custom-select"
                                    v-model="form.lga_id"
                                    required
                                  >
                                    <option value="">-- choose --</option>
                                    <option
                                      v-for="lga in lgaOrigin"
                                      :key="lga.id"
                                      :value="lga.id"
                                    >
                                      {{ lga.lganame }}
                                    </option>
                                  </select>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr />
                    <div class="my-3">
                      <div class="card-header">
                        <div
                          class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                          <i
                            class="header-icon lnr-dice mr-3 text-muted opacity-6"
                          >
                          </i>
                          PRIMARY SCHOOL ATTENDED (OPTIONAL)
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="lgaLoading == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>LGA</span>
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.pry_sch_lga_id"
                                @change="
                                  fetchPublicPrimiarySchool(form.pry_sch_lga_id)
                                "
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="prevLga in ogunLgaOrigin"
                                  :key="prevLga.id"
                                  :value="prevLga.id"
                                >
                                  {{ prevLga.lganame }}
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">School</span>
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.pry_sch_id"
                              >
                                <option value="">-- choose --</option>
                                <option
                                  :value="sch.id"
                                  v-for="(sch, index) in primarySchools"
                                  :key="index"
                                >
                                  {{ sch.school_name }}
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="form-group">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">
                                    Year (From)
                                  </span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.pry_sch_from"
                                >
                                  <option value="">--Select Year--</option>
                                  <option
                                    :value="year"
                                    v-for="year in years"
                                    :key="year"
                                  >
                                    {{ year }}
                                  </option>
                                </select>
                                <div
                                  class="input-group-prepend input-group-append"
                                >
                                  <span class="input-group-text font-w600">
                                    (To)
                                  </span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.pry_sch_to"
                                >
                                  <option value="">--Select Year--</option>
                                  <option
                                    :value="year"
                                    v-for="year in years"
                                    :key="year"
                                  >
                                    {{ year }}
                                  </option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr />
                    <div class="my-3">
                      <div class="card-header">
                        <div
                          class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                          <i
                            class="header-icon lnr-dice mr-3 text-muted opacity-6"
                          >
                          </i>
                          SECONDARY/TECHNICAL SCHOOL ATTENDED
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="lgaLoading == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>LGA</span>
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.sec_sch_lga_id"
                                @change="
                                  fetchPublicSecondarySchool(
                                    form.sec_sch_lga_id,
                                    form.sch_type
                                  )
                                "
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="prevLga in ogunLgaOrigin"
                                  :key="prevLga.id"
                                  :value="prevLga.id"
                                >
                                  {{ prevLga.lganame }}
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >School Type</span
                                >
                              </div>
                              <select
                                @change="
                                  fetchPublicSecondarySchool(
                                    form.sec_sch_lga_id,
                                    form.sch_type
                                  )
                                "
                                class="form-control custom-select"
                                v-model="form.sch_type"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sch in school_type"
                                  :key="sch.id"
                                  :value="sch.id"
                                >
                                  {{ sch.type }}
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">School</span>
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.sec_sch_id"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  :value="sch.id"
                                  v-for="(sch, index) in secondarySchools"
                                  :key="index"
                                >
                                  {{ sch.school_name }}
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-6 mb-3">
                            <div class="form-group">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">
                                    Year (From)
                                  </span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.sec_sch_from"
                                  required
                                >
                                  <option value="">--Select Year--</option>
                                  <option
                                    :value="year"
                                    v-for="year in years"
                                    :key="year"
                                  >
                                    {{ year }}
                                  </option>
                                </select>
                                <div
                                  class="input-group-prepend input-group-append"
                                >
                                  <span class="input-group-text font-w600">
                                    (To)
                                  </span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.sec_sch_to"
                                  required
                                >
                                  <option value="">--Select Year--</option>
                                  <option
                                    :value="year"
                                    v-for="year in years"
                                    :key="year"
                                  >
                                    {{ year }}
                                  </option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr />
                    <div class="my-3">
                      <div class="card-header">
                        <div
                          class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                          <i
                            class="header-icon lnr-dice mr-3 text-muted opacity-6"
                          >
                          </i>
                          PRESENT OCCUPATION
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-sm-12 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >Company/Organization Name</span
                                >
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="form.company_name"
                                required
                              />
                            </div>
                          </div>
                          <div class="col-sm-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">
                                  Industry Area
                                </span>
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.industry_area"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option value="Information Technology">
                                  Information Technology
                                </option>
                                <option value="Engineering">Engineering</option>
                                <option value="Construction">
                                  Construction
                                </option>
                                <option value="Education">Education</option>
                                <option value="Retail">Retail</option>
                                <option value="Mining">Mining</option>
                                <option value="Oil & Gas">Oil & Gas</option>
                                <option value="Manufacturing">
                                  Manufacturing
                                </option>
                                <option value="Entertainment">
                                  Entertainment
                                </option>
                                <option value="Agriculture">Agriculture</option>
                                <option value="Finance">Finance</option>
                                <option value="Finance">Finance</option>
                                <option value="Telecommunication">
                                  Telecommunication
                                </option>
                                <option value="Security">Security</option>
                                <option value="Others">Others</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">
                                  Role / Position
                                </span>
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.role"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option value="Business Owner">
                                  Business Owner
                                </option>
                                <option value="Chief Executive">
                                  Chief Executive
                                </option>
                                <option value="Director">Director</option>
                                <option value="Consultant">Consultant</option>
                                <option value="Manager">Manager</option>
                                <option value="Administrator">
                                  Administrator
                                </option>
                                <option value="Officer">Officer</option>
                                <option value="Clerk">Clerk</option>
                                <option value="Staff">Staff</option>
                                <option value="Others">Others</option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr />

                    <div class="my-3">
                      <div class="card-header">
                        <div
                          class="card-header-title font-size-lg text-capitalize font-weight-normal"
                        >
                          <i
                            class="header-icon lnr-dice mr-3 text-muted opacity-6"
                          >
                          </i>
                          ASSOCIATION INFORMATION
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-sm-12 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >Alumni Association's Name</span
                                >
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="form.association_name"
                                required
                              />
                            </div>
                          </div>
                          <div class="col-sm-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">
                                  Position in Alumni
                                </span>
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.association_position"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option value="Global/National President">
                                  Global/National President
                                </option>
                                <option value="Global/National Vice President">
                                  Global/National Vice President
                                </option>
                                <option
                                  value="Global/National General Secretary"
                                >
                                  Global/National General Secretary
                                </option>
                                <option
                                  value="Global/National Assistant General Secretary"
                                >
                                  Global/National Assistant General Secretary
                                </option>
                                <option
                                  value="Global/National Financial Secretary"
                                >
                                  Global/National Financial Secretary
                                </option>
                                <option value="Global/National Treasurer">
                                  Global/National Treasurer
                                </option>
                                <option
                                  value="Global/National Social Secretary"
                                >
                                  Global/National Social Secretary
                                </option>
                                <option
                                  value="Global/National Education Secretary"
                                >
                                  Global/National Education Secretary
                                </option>
                                <option value="Global/National Auditor">
                                  Global/National Auditor
                                </option>
                                <option value="Global/National Ex-Officio">
                                  Global/National Ex-Officio
                                </option>

                                <option value="Branch President">
                                  Branch President
                                </option>
                                <option value="Branch Vice President">
                                  Branch Vice President
                                </option>
                                <option value="Branch General Secretary">
                                  Branch General Secretary
                                </option>
                                <option
                                  value="Branch Assistant General Secretary"
                                >
                                  Branch Assistant General Secretary
                                </option>
                                <option value="Branch Financial Secretary">
                                  Branch Financial Secretary
                                </option>
                                <option value="Branch Treasurer">
                                  Branch Treasurer
                                </option>
                                <option value="Branch Social Secretary">
                                  Branch Social Secretary
                                </option>
                                <option value="Branch Education Secretary">
                                  Branch Education Secretary
                                </option>
                                <option value="Branch Auditor">
                                  Branch Auditor
                                </option>
                                <option value="Branch Ex-Officio">
                                  Branch Ex-Officio
                                </option>

                                <option value="Set President">
                                  Set President
                                </option>
                                <option value="Set Vice President">
                                  Set Vice President
                                </option>
                                <option value="Set General Secretary">
                                  Set General Secretary
                                </option>
                                <option value="Set Assistant General Secretary">
                                  Set Assistant General Secretary
                                </option>
                                <option value="Set Financial Secretary">
                                  Set Financial Secretary
                                </option>
                                <option value="Set Treasurer">
                                  Set Treasurer
                                </option>
                                <option value="Set Social Secretary">
                                  Set Social Secretary
                                </option>
                                <option value="Set Education Secretary">
                                  Set Education Secretary
                                </option>
                                <option value="Set Auditor">Set Auditor</option>
                                <option value="Set Ex Officio">
                                  Set Ex Officio
                                </option>
                                <option value="Members">Members</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-group">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">
                                    Tenure of office (From)
                                  </span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.tenure_of_office_from"
                                  required
                                >
                                  <option value="">--Select Year--</option>
                                  <option
                                    :value="year"
                                    v-for="year in years"
                                    :key="year"
                                  >
                                    {{ year }}
                                  </option>
                                </select>
                                <div
                                  class="input-group-prepend input-group-append"
                                >
                                  <span class="input-group-text font-w600">
                                    (To)
                                  </span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.tenure_of_office_to"
                                  required
                                >
                                  <option value="">--Select Year--</option>
                                  <option
                                    :value="year"
                                    v-for="year in years"
                                    :key="year"
                                  >
                                    {{ year }}
                                  </option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="card card-body">
                      <div class="row">
                        <div class="col-sm-4">
                          <inertia-link :href="'/login'">
                            <button class="btn btn-block btn-gray" type="reset">
                              << Back to login
                            </button>
                          </inertia-link>
                        </div>
                        <div class="col-sm-4"></div>
                        <div class="col-sm-4">
                          <button
                            class="btn btn-block btn-primary"
                            type="submit"
                          >
                            Submit my Form
                          </button>
                        </div>
                      </div>
                    </div>
                  </section>
                </form>
              </div>

              <div class="d-block text-center card-footer clearfix"></div>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </div>
</template>

<script>
// import Main from "@/Layout/Wrappers/baseLayout";
// import PageTitle from "@/Layout/Components/PageTitle";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";

import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
  props: ["application_id", "data"],
  components: {
    // PageTitle,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data: () => ({
    loading: false,
    getSchoolLoading: false,
    getSchoolTwoLoading: false,
    getSchoolThreeLoading: false,
    heading: "Screening Test Application",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
    stOrigin: "",
    physicalChallenges: [
      { name: "Deaf", value: "deaf" },
      { name: "Dumb", value: "dumb" },
      { name: "Blind", value: "blind" },
      { name: "Lame", value: "lame" },
      { name: "Others", value: "others" },
    ],
    selectedChallenges: [],
    pry_school_state: "",
    sec_school_state: "",
    applicant: {},
    states: {},
    lgaLoading: false,
    lgaOrigin: {},
    ogunLgaOrigin: {},
    prevSchoolLga: {},
    primarySchools: {},
    secondarySchools: {},
    school_type: {},
    schoolLga1: "",
    schoolLga2: "",
    schoolLga3: "",
    ogunLgas: {},
    formTitle: "Passport",
    imgType: "image/x-png,image/gif,image/jpeg",
    fileName: "Select image",
    filetype: "",
    secSchoolLga: [],
    schoolOne: [],
    schoolTwo: [],
    years: [],
    schoolThree: [],
    from: 1950,
    to: new Date().getFullYear(),
  }),
  // layout: (h, page) => h(Main, [page]),
  methods: {
    getImgData(data) {
      this.form.image = data;
    },
    updateSettings(event) {
      this.form.physical_challeng = event.value;
    },

    fetchSchoolType() {
      axios
        .get(route("api.school_type"))
        .then((res) => {
          this.school_type = res.data;
        })
        .catch((err) => {});
    },
    fetchStates() {
      axios
        .get(route("api.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {});
    },
    fetchLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + state_id)
        .then((res) => {
          this.lgaOrigin = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchOnlyOgunLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgaOrigin = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },

    fetchPublicPrimiarySchool(lgaid) {
      axios
        .get("/api/state/fetchPrimarySchool/" + lgaid)
        .then((res) => {
          this.primarySchools = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchPublicSecondarySchool(lgaid, sch_type) {
      axios
        .get("/api/state/fetchSecondarySchool/" + lgaid + "/" + sch_type)
        .then((res) => {
          this.secondarySchools = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },

    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },
    getSchoolChoiceOne(schoolLga1) {
      this.getSchoolLoading = true;
      axios
        .get(
          this.route("core.structure.school.get", {
            filters: { lga: schoolLga1, sch_choice: 1 },
          })
        )
        .then((res) => {
          this.schoolOne = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },
    getSchoolChoiceTwo(schoolLga2) {
      this.getSchoolTwoLoading = true;
      axios
        .get(
          this.route("core.structure.school.get", {
            filters: { lga: schoolLga2, sch_choice: 1 },
          })
        )
        .then((res) => {
          this.schoolTwo = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolTwoLoading = false;
        });
    },
    getSchoolChoiceThree(schoolLga3) {
      this.getSchoolThreeLoading = true;
      axios
        .get(
          this.route("core.structure.school.get", {
            filters: { lga: schoolLga3, sch_choice: 1 },
          })
        )
        .then((res) => {
          this.schoolThree = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolThreeLoading = false;
        });
    },
    submitApplication() {
      this.$swal({
        icon: "warning",
        title: "Submit Application",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(route("alumni.create"), this.form)
            .then((res) => {
              toastr.success("Successfully Submitted the form", "Success");
              this.$inertia.visit("/alumni/form/" + res.data.id);
            })
            .catch((err) => {
              // console.log(err.response);
              this.$swal(
                "Error",
                `An account already exist for this user <a href="/alumni/form/${err.response.data.data}"> click  here </a> to view`,
                "error"
              );
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    inittahun() {
      let years = [];
      for (var i = this.from; i <= new Date().getFullYear() + 3; i++) {
        years.push(i);
      }

      this.years = years;
    },
  },
  computed: {},
  mounted() {
    this.fetchStates();
    // this.getApplicantDetails();
    this.fetchOgunLga();
    this.fetchOnlyOgunLgaOrigin();
    this.fetchSchoolType();

    this.inittahun();
  },
};
</script>

<style lang="scss" scoped>
hr {
  border: 2px solid #d3d3d35c !important;
}
</style>
