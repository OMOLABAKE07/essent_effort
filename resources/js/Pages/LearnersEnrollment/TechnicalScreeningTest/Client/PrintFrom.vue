<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Print Form
              </div>
              <div class="ml-auto pr-3">
                <!-- Button for large screens -->
                <button
                  class="btn btn-secondary large-screen vf"
                  @click="printSection('printArea')"
                >
                  <i class="fas fa-print"></i> Print Form
                </button>

                <!-- Button for small screens -->
                <button
                  class="btn btn-secondary small-screen vf"
                  @click="print"
                >
                  <i class="fas fa-print"></i> Print Form
                </button>
              </div>
            </div>
            <div class="card-body">
              <vue-easy-print tableShow ref="easyPrint" class="reg-table">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />

                <div class="container p-2" id="printArea">
                  <div class="row">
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
                          MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN
                          STATE
                        </h3>
                        <p class="others">
                          APPLICATION FOR SCREENING TEST INTO OGUN STATE
                          TECHNICAL & VOCATIONAL SCHOOLS FOR <br />
                          {{ applicant?.admission?.session?.session_name }}
                          ACADEMIC SESSION
                        </p>
                        <p class="others">APPLICATION FORM</p>
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <h3 class="info pt-2">A. General Information</h3>
                      <p>
                        Please note that this form is not a guarantee of
                        admission into any of the Ogun State Technical &
                        Vocational Education Board (OGSTVEB) but your
                        eligibility for writing the technical School screening
                        test. Therefore ensure that you fill appropriately and
                        submit after completion. Ensure that you enter your
                        preferred school of choice and other available options
                        to allow shedding of candidates in case the 1st choice
                        is filled-up as request for change of choice of school
                        shall not be entertained without valid reason(s). Your
                        1st choice of school will automatically serve as your
                        Examination Centre. Candidates are to give full, correct
                        and detailed information where necessary. Otherwise, the
                        application will be invalid.
                      </p>
                      <h3 class="info pt-2">B. Candidate`s Personal Details</h3>
                      <div class="table-responsive">
                        <table
                          class="table table-hover table-bordered table-sm"
                        >
                          <tbody>
                            <tr>
                              <td rowspan="8" width="20%">
                                <img
                                  :src="applicant?.user?.image"
                                  alt="img logo"
                                  height="200px"
                                  width="200px"
                                />
                              </td>
                              <td width="50%">
                                <b>Learner ID :</b>
                                {{
                                  applicant?.user ? applicant?.user?.userid : ""
                                }}
                              </td>
                              <td width="50%">
                                <b> Applicant Number :</b>
                                {{ applicant?.form_number }}
                              </td>
                            </tr>
                            <tr>
                              <td colspan="2">
                                <b>Fullname :</b>
                                {{ applicant?.user?.lname | capitalize }} &nbsp;
                                {{ applicant?.user?.fname }} &nbsp;
                                {{ applicant?.user?.mname }}
                              </td>
                            </tr>
                            <tr>
                              <td width="50%">
                                <b>Date of Birth :</b>
                                {{ applicant?.user?.dob }}
                              </td>
                              <td width="50%">
                                <b> Gender :</b>
                                {{ applicant?.user?.sex }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>State Of Origin :</b>
                                {{
                                  applicant?.user?.lga?.state &&
                                  applicant?.user.lga?.state?.stname
                                }}
                              </td>
                              <td>
                                <b>LGA of Origin:</b>
                                {{ applicant?.user.lga.lganame }}
                              </td>
                            </tr>
                            <tr>
                              <td colspan="2">
                                <b>Residence Address :</b>
                                {{ applicant?.user.address }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Parent Full Name :</b>
                                {{ applicant?.p_full_name }}
                              </td>
                              <td>
                                <b>Disability :</b>
                                {{ applicant?.physical_challeng }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Parent Address :</b>
                                {{ applicant?.p_address }}
                              </td>
                              <td>
                                <b>Parent Phone Number :</b>
                                {{ applicant?.p_phone }}
                              </td>
                            </tr>
                            <tr>
                              <td colspan="2">
                                <b>Candidate Signature / Date :</b>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      <h3 class="info pt-2">C. Previous School Attended</h3>
                      <div class="table-responsive">
                        <table
                          class="table table-hover table-bordered table-sm"
                          v-if="
                            applicant?.prev_sch_id && applicant?.prev_sch_id > 0
                          "
                        >
                          <tbody>
                            <tr>
                              <td colspan="2">
                                <b>School Name :</b>
                                {{ applicant?.prev_school?.school_name }} ({{
                                  applicant?.prev_school?.school_code
                                }})
                              </td>
                            </tr>
                            <tr>
                              <td colspan="2">
                                <b>School Address :</b>
                                {{ applicant?.prev_school?.address }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>School State / LGA:</b>
                                {{
                                  applicant?.prev_school?.lga &&
                                  applicant?.prev_school?.lga?.state?.stname
                                }}
                                /
                                {{
                                  applicant?.prev_school?.lga &&
                                  applicant?.prev_school?.lga?.lganame
                                }}
                              </td>
                              <!-- <td>
                              <b>Year Admitted To Primary One :</b>
                              {{ applicant.prev_sch_year_one }}
                            </td> -->
                            </tr>
                            <tr>
                              <td>
                                <b>Present Class :</b>
                                Primary 6
                              </td>
                              <td>
                                <b>Name of Head Teacher:</b>
                                {{ applicant?.prev_school?.school_head }}
                              </td>
                            </tr>
                            <tr>
                              <td colspan="2">
                                <b>Signature, Stamp and Date :</b>
                              </td>
                            </tr>
                          </tbody>
                        </table>

                        <table
                          class="table table-hover table-bordered table-sm"
                          v-else
                        >
                          <tbody>
                            <tr>
                              <td colspan="2">
                                <b>School Name :</b>
                                {{ applicant?.prev_sch_name }} ({{
                                  applicant?.prev_sch_category
                                }})
                              </td>
                            </tr>
                            <tr>
                              <td colspan="2">
                                <b>School Address :</b>
                                {{ applicant?.prev_sch_address }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>School State / LGA:</b>
                                {{
                                  applicant?.prev_sch_lgas &&
                                  applicant?.prev_sch_lgas.state.stname
                                }}
                                /
                                {{
                                  applicant?.prev_sch_lgas &&
                                  applicant?.prev_sch_lgas?.lganame
                                }}
                              </td>
                              <td>
                                <b>Year Admitted To Primary One :</b>
                                {{ applicant?.prev_sch_year_one }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Present Class :</b>
                                {{ applicant?.prev_sch_cur_class }}
                              </td>
                              <td>
                                <b>Name of Head Teacher:</b>
                                {{ applicant?.prev_sch_head_teacher }}
                              </td>
                            </tr>
                            <tr>
                              <td colspan="2">
                                <b>Signature, Stamp and Date :</b>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>

                      <h3 class="info pt-2">D. Applicant School Choice</h3>
                      <div class="table-responsive">
                        <table
                          class="table table-hover table-bordered table-sm"
                        >
                          <thead>
                            <tr>
                              <th>Choice</th>
                              <th>School Name</th>
                              <th>School Code</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>1st</td>

                              <td>
                                {{ applicant?.school_choice_one?.school_name }}
                              </td>
                              <td>
                                {{ applicant?.school_choice_one?.school_code }}
                              </td>
                            </tr>
                            <tr>
                              <td>2nd</td>
                              <td>
                                {{ applicant?.school_choice_two?.school_name }}
                              </td>
                              <td>
                                {{ applicant?.school_choice_two?.school_code }}
                              </td>
                            </tr>
                            <tr>
                              <td>3rd</td>
                              <td>
                                {{
                                  applicant?.school_choice_three?.school_name
                                }}
                              </td>
                              <td>
                                {{
                                  applicant?.school_choice_three?.school_code
                                }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <hr
                    class="border-bottom my-3"
                    style="
                      border-bottom: 3px solid dashed;
                      margin: 2rem 0px !important;
                    "
                  />
                  <div class="row head">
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
                          MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN
                          STATE
                        </h3>
                        <p class="others">
                          APPLICATION FOR SCREENING TEST INTO OGUN STATE
                          TECHNICAL & VOCATIONAL SCHOOLS FOR <br />
                          {{ applicant?.admission?.session?.session_name }}
                          ACADEMIC SESSION
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm">
                      <tbody>
                        <tr>
                          <td rowspan="6" width="22%">
                            <img
                              :src="applicant?.user?.image"
                              alt="img logo"
                              height="200px"
                              width="200px"
                            />
                          </td>
                          <td>
                            <b>Candidate Name:</b>
                            {{ applicant?.user?.lname | capitalize }} &nbsp;
                            {{ applicant?.user?.fname }} &nbsp;
                            {{ applicant?.user?.mname }}
                          </td>
                          <td>
                            <b>Examination No. :</b>
                            {{ applicant?.form_number }}
                          </td>
                        </tr>
                        <tr>
                          <td colspan="2">
                            <b>Name Of Screening Center :</b>
                            {{ applicant?.school_choice_one?.school_name }} ({{
                              applicant?.school_choice_one?.school_code
                            }})
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <b>Date Of Screening :</b>
                            {{
                              applicant?.admission?.exam_date_and_time
                                | moment("dddd Do MMMM, YYYY")
                            }}
                            <b>Time :</b>
                            {{
                              applicant?.admission?.exam_date_and_time
                                | moment("hh:mm a")
                            }}
                            Prompt.
                          </td>
                          <td>
                            <b>State Of origin :</b>
                            <span style="font-weight: normal">
                              {{
                                applicant?.user?.lga?.state &&
                                applicant?.user?.lga?.state.stname
                              }}</span
                            >
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <b>Name of Head Teacher:</b>
                            {{
                              applicant?.prev_sch_id &&
                              applicant?.prev_sch_id > 0
                                ? applicant?.prev_school?.school_head
                                : applicant?.prev_sch_head_teacher
                            }}
                          </td>
                          <td>
                            <b>Phone Number :</b>
                          </td>
                        </tr>
                        <tr>
                          <td colspan="2">
                            <b>Signature Stamp and Date :</b>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <h5 style="text-align: center color:red" class="centre">
                    Please note that your 1st choice of school will
                    automatically serve as your Examination Center.
                  </h5>
                </div>
              </vue-easy-print>
            </div>

            <div class="d-block text-center card-footer clearfix"></div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";
import vueEasyPrint from "vue-easy-print";

import {
  faAngleDown,
  faArrowLeft,
  faPrint,
  faArrowRight,
  faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
  props: {
    applicant: Object,
  },
  components: {
    PageTitle,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    faPrint,
    vueEasyPrint,
  },
  data: () => ({
    loading: false,
    heading: "Technical Screening Test Application Form",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    printSection(id) {
      this.$htmlToPaper(id);
    },
    print() {
      this.$refs.easyPrint.print();
    },
  },
  mounted() {
    console.log(this.applicant);
  },
};
</script>

<style scoped>
.info {
  font-size: 18px !important;
}

.logo {
  /* text-align: center; */
  margin-top: 10px;
  display: inline;
}

.first-text {
  text-align: center;
  display: inline;
}

.others {
  font-size: 16px;
}

.vf {
  display: none; /* Hide buttons by default */
}

/* Media query for large screens (992px and above) */
@media (min-width: 992px) {
  .large-screen {
    display: inline-block; /* Display large-screen button */
  }
}

/* Media query for small screens (up to 991px) */
@media (max-width: 991px) {
  .small-screen {
    display: inline-block; /* Display small-screen button */
  }
}

@media print {
  .general {
    font-size: 20px !important;
    font-weight: bold;
  }

  .primary {
    padding-top: 0px !important;
  }

  .head {
    padding-top: 10px;
  }

  .others {
    font-weight: bold !important;
    font-size: 20px;
  }

  .centre {
    font-weight: bold;
    padding-top: 10px;
  }
  h3 {
    font-size: 19px;
  }
  .others {
    font-size: 16px;
  }
}
</style>
