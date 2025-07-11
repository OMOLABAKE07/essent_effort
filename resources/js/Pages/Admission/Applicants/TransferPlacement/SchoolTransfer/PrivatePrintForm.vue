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
                <button
                  v-if="status"
                  class="btn btn-secondary"
                  @click="print()"
                >
                  <i class="fas fa-print"></i> Print Form
                </button>
              </div>
            </div>
            <div class="card-body">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="container p-2" v-if="status" id="printArea">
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
                      <h5 style="color: green; font-weight: bold">
                        MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                      </h5>
                      <p class="others">
                        APPLICATION FOR SCHOOL TRANSFER INTO ANY OF OGUN STATE
                        SCHOOLS FOR <br />
                        {{ form.session_name }} ACADEMIC SESSION
                      </p>
                      <p class="others">SCHOOL TRANSFER APPLICATION FORM</p>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <!-- <h3 class="info pt-2">A. General Information</h3>
                    <p>
                      Please note that this form is not a guarantee of admission
                      into any of the Ogun State Flagship Schools but your
                      eligibility for writing the screening test. Therefore
                      ensure that you fill appropriately and submit after
                      completion. Ensure that you enter your preferred school of
                      choice and other available options to allow shedding of
                      candidates in case the 1st choice is filled-up as request
                      for change of choice of school shall not be entertained
                      without valid reason(s). Your 1st choice of school will
                      automatically serve as your Examination Centre. Candidates
                      are to give full, correct and detailed information where
                      necessary. Otherwise, the application will be invalid.
                    </p> -->
                    <h3 class="info pt-2">A. Candidate`s Personal Details</h3>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered table-sm">
                        <tbody>
                          <tr>
                            <td rowspan="7" width="20%">
                              <img
                                :src="form.image"
                                alt="img logo"
                                height="200px"
                                width="200px"
                              />
                            </td>
                            <td colspan="2">
                              <b>Fullname :</b>
                              {{ form.lname | capitalize }} &nbsp;
                              {{ form.fname }} &nbsp;
                              {{ form.mname }}
                            </td>
                          </tr>
                          <tr>
                            <td width="50%">
                              <b>Date of Birth :</b>
                              {{ form.dob }}
                            </td>
                            <td width="50%">
                              <b> Gender :</b>
                              {{ form.gender }}
                            </td>
                          </tr>
                          <tr>
                            <td v-if="form.lgas">
                              <b>State Of Origin :</b>
                              {{ form.lgas.state && form.lgas.state.stname }}
                            </td>
                            <td v-if="form.lgas">
                              <b>LGA of Origin:</b>
                              {{ form.lgas.lganame }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>Residence Address :</b>
                              {{ form.address }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <b>Parent Full Name :</b>
                              {{ form.p_full_name }}
                            </td>
                            <td>
                              <b>Disability :</b>
                              {{ form.physical_challeng }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <b>Parent Address :</b>
                              {{ form.p_address }}
                            </td>
                            <td>
                              <b>Parent Phone Number :</b>
                              {{ form.p_phone }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2" style="text-transform: capitalize">
                              <b>Approval Status :</b>
                              {{
                                form.transfer_placement &&
                                form.transfer_placement.status
                              }}
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <h3 class="info pt-2">B. School Attended</h3>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered table-sm">
                        <tbody>
                          <tr>
                            <td colspan="2">
                              <b>School Name :</b>
                              {{ form.prev_sch_name }} ({{
                                form.prev_sch_category
                              }})
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>School Address :</b>
                              {{ form.prev_sch_address }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>School Email :</b>
                              {{ form.prev_sch_email }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>School Phone :</b>
                              {{ form.prev_sch_phone }}
                            </td>
                          </tr>
                          <tr>
                            <td v-if="form.prev_sch_lgas">
                              <b>School State / LGA:</b>
                              {{
                                form.prev_sch_lgas &&
                                form.prev_sch_lgas.state.stname
                              }}
                              /
                              {{
                                form.prev_sch_lgas && form.prev_sch_lgas.lganame
                              }}
                            </td>
                            <td>
                              <b>Year Admitted To Present School :</b>
                              {{ form.prev_sch_year_one }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <tr>
                                <td>
                                  <b>Present Class :</b>
                                  {{ form.class && form.class.name }}
                                </td>
                                <td>
                                  <b>Class Sought:</b>
                                  {{ soughted_class }}
                                </td>
                              </tr>
                            </td>
                            <td>
                              <b>Name of Principal:</b>
                              {{ form.prev_sch_head_teacher }}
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

                    <h3 class="info pt-2">C. Applicant School Choice</h3>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered table-sm">
                        <thead>
                          <tr>
                            <th>School Name</th>
                            <th>School Code</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td v-if="form.school_choice_one">
                              {{ form.school_choice_one.school_name }}
                            </td>
                            <td v-if="form.school_choice_one">
                              {{ form.school_choice_one.school_code }}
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
                      <h5 style="color: green; font-weight: bold">
                        MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                      </h5>
                      <p class="others">
                        APPLICATION FOR SCHOOL TRANSFER INTO ANY OF OGUN STATE
                        SCHOOLS FOR <br />
                        {{ form.session_name }} ACADEMIC SESSION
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
                            :src="form.image"
                            alt="img logo"
                            height="200px"
                            width="200px"
                          />
                        </td>
                        <td>
                          <b>Candidate Name:</b>
                          {{ form.lname }} {{ form.fname }}
                          {{ form.mname }}
                        </td>
                        <td>
                          <b>Form No. :</b>
                          {{ form.form_number }}
                        </td>
                      </tr>
                      <!-- <tr>
                      <td colspan="2">
                        <b>Name Of Screening Center :</b>
                        {{ form.school_choice_one.school_name }} ({{ form.school_choice_one.school_code }})
                      </td>
                    </tr> -->
                      <tr>
                        <!-- <td>
                        <b>Date Of Screening :</b>
                        {{form.exam_date_and_time | moment("dddd Do MMMM, YYYY")}}
                        <b>Time :</b> {{form.exam_date_and_time | moment("hh:mm a")}} Prompt.
                      </td> -->
                        <td v-if="form.lgas">
                          <b>State Of origin :</b>
                          <span style="font-weight: normal">
                            {{
                              form.lgas.state && form.lgas.state.stname
                            }}</span
                          >
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <b>Name of Head Teacher:</b>
                          {{ form.prev_sch_head_teacher }}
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
                <!-- <h5 style="text-align: center color:red" class="centre">
                  Please note that your 1st choice of school will automatically
                  serve as your Examination Center.
                </h5> -->
              </div>
              <div class="alert alert-info" v-else>
                <h5>No record found</h5>
              </div>
            </div>

            <div class="d-block text-center card-footer clearfix"></div>
          </div>
        </div>
      </div>
    </transition>
    <vue-easy-print tableShow ref="easyPrint" class="reg-table">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <!-- <div class="card-header-tab card-header">
              <div
                class="
                  card-header-title
                  font-size-lg
                  text-capitalize
                  font-weight-normal
                "
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Print Form
              </div>
              <div class="ml-auto pr-3">
                <button
                  class="btn btn-secondary"
                  @click="print"
                >
                  <i class="fas fa-print"></i> Print Form
                </button>
              </div>
            </div> -->
            <div class="card-body px-0">
              <!-- <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              /> -->
              <div class="px-0" id="printArea">
                <div class="row">
                  <div class="col-1">
                    <div class="logo">
                      <img
                        src="https://ogsera.ogunstate.gov.ng/assets/web_assets/img/Ogun.png"
                        alt=""
                        height="120px"
                      />
                    </div>
                  </div>
                  <div class="col-11">
                    <div class="first-text text-center">
                      <h5 style="color: green; font-weight: bold">
                        MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                      </h5>
                      <p class="others">
                        APPLICATION FOR SCHOOL TRANSFER INTO ANY OF OGUN STATE
                        SCHOOLS FOR <br />
                        {{ form.session_name }} ACADEMIC SESSION
                      </p>
                      <p class="others">SCHOOL TRANSFER APPLICATION FORM</p>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <!-- <h3 class="info pt-2">A. General Information</h3>
                    <p>
                      Please note that this form is not a guarantee of admission
                      into any of the Ogun State Flagship Schools but your
                      eligibility for writing the screening test. Therefore
                      ensure that you fill appropriately and submit after
                      completion. Ensure that you enter your preferred school of
                      choice and other available options to allow shedding of
                      candidates in case the 1st choice is filled-up as request
                      for change of choice of school shall not be entertained
                      without valid reason(s). Your 1st choice of school will
                      automatically serve as your Examination Centre. Candidates
                      are to give full, correct and detailed information where
                      necessary. Otherwise, the application will be invalid.
                    </p> -->
                    <h3 class="info pt-2">A. Candidate`s Personal Details</h3>
                    <p class="text-right mb-0">
                      <b>Learner's Id:</b> {{ form.learner_id }}
                    </p>

                    <div class="table-responsive">
                      <table class="table table-hover table-bordered table-sm">
                        <tbody>
                          <tr>
                            <td rowspan="7" width="20%">
                              <img
                                :src="form.image"
                                alt="img logo"
                                height="200px"
                                width="200px"
                              />
                            </td>
                            <td colspan="2">
                              <b>Fullname :</b>
                              {{ form.lname | capitalize }} &nbsp;
                              {{ form.fname }} &nbsp;
                              {{ form.mname }}
                            </td>
                          </tr>
                          <tr>
                            <td width="50%">
                              <b>Date of Birth :</b>
                              {{ form.dob }}
                            </td>
                            <td width="50%">
                              <b> Gender :</b>
                              {{ form.gender }}
                            </td>
                          </tr>
                          <tr>
                            <td v-if="form.lgas">
                              <b>State Of Origin :</b>
                              {{ form.lgas.state && form.lgas.state.stname }}
                            </td>
                            <td v-if="form.lgas">
                              <b>LGA of Origin:</b>
                              {{ form.lgas.lganame }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>Residence Address :</b>
                              {{ form.address }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <b>Parent Full Name :</b>
                              {{ form.p_full_name }}
                            </td>
                            <td>
                              <b>Disability :</b>
                              {{ form.physical_challeng }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <b>Parent Address :</b>
                              {{ form.p_address }}
                            </td>
                            <td>
                              <b>Parent Phone Number :</b>
                              {{ form.p_phone }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2" style="text-transform: capitalize">
                              <b>Approval Status :</b>
                              {{
                                form.transfer_placement &&
                                form.transfer_placement.status
                              }}
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <h3 class="info pt-2">B. School Attended</h3>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered table-sm">
                        <tbody>
                          <tr>
                            <td colspan="2">
                              <b>School Name :</b>
                              {{ form.prev_sch_name }} ({{
                                form.prev_sch_category
                              }})
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>School Address :</b>
                              {{ form.prev_sch_address }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>School Email :</b>
                              {{ form.prev_sch_email }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>School Phone :</b>
                              {{ form.prev_sch_phone }}
                            </td>
                          </tr>
                          <tr>
                            <td v-if="form.prev_sch_lgas">
                              <b>School State / LGA:</b>
                              {{
                                form.prev_sch_lgas &&
                                form.prev_sch_lgas.state.stname
                              }}
                              /
                              {{
                                form.prev_sch_lgas && form.prev_sch_lgas.lganame
                              }}
                            </td>
                            <td>
                              <b>Year Admitted To Primary One :</b>
                              {{ form.prev_sch_year_one }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <tr>
                                <td>
                                  <b>Present Class :</b>
                                  {{ form.class && form.class.name }}
                                </td>
                                <td>
                                  <b>Class Sought: </b>
                                  {{ soughted_class }}
                                </td>
                              </tr>
                            </td>
                            <td>
                              <b>Name of Head Teacher:</b>
                              {{ form.prev_sch_head_teacher }}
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

                    <h3 class="info pt-2">C. Applicant School Choice</h3>
                    <div class="table-responsive">
                      <table class="table table-hover table-bordered table-sm">
                        <thead>
                          <tr>
                            <th>School Name</th>
                            <th>School Code</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td v-if="form.school_choice_one">
                              {{ form.school_choice_one.school_name }}
                            </td>
                            <td v-if="form.school_choice_one">
                              {{ form.school_choice_one.school_code }}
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
                <!-- <div class="row head">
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
                      <h5 style="color: green; font-weight: bold">
                        MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                      </h5>
                      <p class="others">
                        APPLICATION FOR SCHOOL TRANSFER  INTO ANY OF OGUN
                        STATE FLAGSHIP SCHOOLS FOR <br />
                        {{form.session_name}} ACADEMIC SESSION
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
                          :src="form.image"
                          alt="img logo"
                          height="200px"
                          width="200px"
                        />
                      </td>
                       <td>
                        <b>Candidate Name:</b>
                        {{ form.lname }} {{ form.fname }}
                        {{ form.mname }}
                      </td>
                      <td>
                        <b>Form No. :</b>
                        {{ form.form_number }}
                      </td>

                    </tr>
                    
                    <tr>
                      
                      <td>
                        <b>State Of origin :</b>
                        <span style="font-weight: normal">
                          {{  form.lgas.state && form.lgas.state.stname }}</span>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <b>Name of Head Teacher:</b>
                        {{ form.prev_sch_head_teacher }}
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
                </div> -->
                <!-- <h5 style="text-align: center color:red" class="centre">
                  Please note that your 1st choice of school will automatically
                  serve as your Examination Center.
                </h5> -->
              </div>
            </div>

            <div class="d-block text-center card-footer clearfix"></div>
          </div>
        </div>
      </div>
    </vue-easy-print>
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
  props: ["application_id"],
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
    heading: "School Transfer Application Form (Private)",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
    soughted_class: "not-set",
    status: false,
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    getApplicantDetails() {
      this.loading = true;
      axios
        .post(
          route(
            "admission.transfer_placement.school_transfer.get_form_applicant_private_details"
          ),
          { id: this.application_id }
        )
        .then((res) => {
          if (res.status == 219) {
            // alert()
            this.$swal(
              "Error",
              "Could not find reference for the given Id",
              "error"
            );
            this.$inertia.visit(res.data.redirect, {
              method: "get",
            });
            return;
          }

          if (res.data.transfer_placement.class_school != null) {
            this.soughted_class =
              res.data.transfer_placement.class_school.class_description[0]
                .class_programme[0].classess[0].name +
              " " +
              res.data.transfer_placement.class_school.class_description[0]
                .name;
          }

          this.form = res.data;
          this.status = true;
        })
        .catch((err) => {
          this.status = false;

          if (err.response.status == 404) {
            return this.$swal(
              "Error",
              "No record found for this applicant ",
              "error"
            );
          }
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    printSection(id) {
      this.$htmlToPaper(id);
    },
    print() {
      this.$refs.easyPrint.print();
    },
  },
  mounted() {
    this.getApplicantDetails();
  },
};
</script>

<style scoped>
.info {
  font-size: 18px !important;
}

.logo {
  /* text-align: center; */
  /* margin-top: 10px;
  display: inline; */
}

.first-text {
  text-align: center;
  display: inline;
}

.others {
  font-size: 16px;
}
.reg-table {
  display: none;
}

@media Print {
  .reg-table {
    display: block !important;
  }
  .others {
    font-size: 17px !important;
  }
  /* .logo img{
   width:20px !important;
  } */
}
</style>
