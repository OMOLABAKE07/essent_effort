<template>
  <div>
    <div class="my-wrapper bg-plum-plate bg-animation" v-if="print_form_status">
      <div class="container">
        <transition name="fade" mode="out-in" style="height: 100vh">
          <div class="row">
            <div class="col-sm-12">
              <div class="mb-3 card" v-if="form">
                <div class="card-header-tab card-header">
                  <div
                    class="card-header-title font-size-lg text-capitalize font-weight-normal"
                  >
                    <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                    </i>
                    Print Form
                  </div>
                  <div class="ml-auto pr-3">
                    <button
                      class="btn btn-secondary"
                      @click="printSection('printArea')"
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
                          <p class="others">SCHOOL ALUMNI REGISTRATION FORM</p>
                        </div>
                      </div>
                      <div class="col-sm-12">
                        <h3 class="info pt-2">A. General Information</h3>
                        <p>
                          Please go through the given data below if its actually
                          your information and print a copy.
                        </p>
                        <h3 class="info pt-2">
                          B. Candidate`s Personal Details
                        </h3>
                        <table
                          class="table table-hover table-bordered table-sm"
                        >
                          <tbody>
                            <tr>
                              <td><b>Title :</b></td>
                              <td>{{ form.title | capitalize }}</td>
                            </tr>

                            <tr></tr>
                            <tr>
                              <td><b>Surname Name :</b></td>
                              <td>{{ form.lname | capitalize }}</td>
                            </tr>

                            <tr>
                              <td><b>First Name :</b></td>
                              <td>{{ form.fname }} &nbsp;</td>
                            </tr>
                            <tr>
                              <td><b>Middle Name :</b></td>
                              <td>{{ form.mname }}</td>
                            </tr>
                            <tr>
                              <td width="50%">
                                <b>Email :</b>
                                {{ form.email }}
                              </td>
                              <td width="50%">
                                <b> Phone Number :</b>
                                {{ form.phone }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>State Of Origin :</b>
                                {{ form.lgas.state.stname }}
                              </td>
                              <td>
                                <b>LGA of Origin:</b>
                                {{ form.lgas.lganame }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                        <h3 class="info pt-2">C. Primary School Attended</h3>
                        <table
                          class="table table-hover table-bordered table-sm"
                        >
                          <tbody>
                            <tr>
                              <td>
                                <b>School Name :</b>
                              </td>
                              <td>
                                {{
                                  form.primary_school &&
                                  form.primary_school.school_name
                                }}
                              </td>
                            </tr>

                            <tr>
                              <td>
                                <b>School State / LGA:</b>
                              </td>
                              <td>
                                {{
                                  form.pry_sch_lgas &&
                                  form.pry_sch_lgas.state.stname
                                }}
                                /
                                {{
                                  form.pry_sch_lgas && form.pry_sch_lgas.lganame
                                }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Year:</b>
                              </td>
                              <td>
                                from({{ form.pry_sch_from }}) - to({{
                                  form.pry_sch_to
                                }})
                              </td>
                            </tr>
                          </tbody>
                        </table>
                        <h3 class="info pt-2">D. Secondary School Attended</h3>
                        <table
                          class="table table-hover table-bordered table-sm"
                        >
                          <tbody>
                            <tr>
                              <td>
                                <b>School Name :</b>
                              </td>
                              <td>
                                {{
                                  form.secondary_school &&
                                  form.secondary_school.school_name
                                }}
                              </td>
                            </tr>

                            <tr>
                              <td>
                                <b>School State / LGA:</b>
                              </td>
                              <td>
                                {{ form.sec_sch_lgas.state.stname }} /
                                {{ form.sec_sch_lgas.lganame }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Year:</b>
                              </td>
                              <td>
                                from({{ form.sec_sch_from }}) - to({{
                                  form.sec_sch_to
                                }})
                              </td>
                            </tr>
                          </tbody>
                        </table>
                        <h3 class="info pt-2">D. Present Occupation</h3>
                        <table
                          class="table table-hover table-bordered table-sm"
                        >
                          <tbody>
                            <tr>
                              <td>
                                <b>Company/Organisation Name :</b>
                              </td>
                              <td>
                                {{ form.company_name }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Industry Area :</b>
                              </td>
                              <td>
                                {{ form.industry_area }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Role/Position :</b>
                              </td>
                              <td>
                                {{ form.role }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                        <h3 class="info pt-2">E. Association Information</h3>
                        <table
                          class="table table-hover table-bordered table-sm"
                        >
                          <tbody>
                            <tr>
                              <td>
                                <b>Alumni Association's Name :</b>
                              </td>
                              <td>
                                {{ form.association_name }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Alumni Association's Position :</b>
                              </td>
                              <td>
                                {{ form.association_position }}
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <b>Tenure of Service :</b>
                              </td>
                              <td>
                                from({{ form.tenure_of_office_from }}) - to({{
                                  form.tenure_of_office_to
                                }})
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>

                <div
                  class="d-block text-center card-footer clearfix"
                  v-if="$page.props.auth.user"
                >
                  <div class="row">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                      <inertia-link :href="'/alumni/admin'">
                        <button class="btn btn-block btn-primary" type="submit">
                          << Back
                        </button>
                      </inertia-link>
                    </div>
                  </div>
                </div>
                <div class="d-block text-center card-footer clearfix" v-else>
                  <div class="row">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                      <inertia-link :href="'/login'">
                        <button class="btn btn-block btn-primary" type="submit">
                          << Back to login
                        </button>
                      </inertia-link>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </transition>
      </div>
    </div>
    <div v-else class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <center>
            <a href="/">
              <!-- <img :src="'/images/ministry_logo.png'" width="250px" alt /> -->
            </a>
          </center>
          <div class="modal-dialog w-100 mx-auto">
            <div class="modal-content">
              <div class="modal-body">
                <div class="h5 modal-title text-center">
                  <h4 class="mt-2">
                    <div>Error, No record found</div>
                  </h4>
                </div>
                <!-- No record found -->
              </div>
            </div>
          </div>
          <div class="text-center text-white opacity-8 mt-3">
            Powered by &nbsp;
            <a href="https://edutams.net/" target="_blank"
              ><img
                class="img-fluid"
                src="/images/tams@2x.png"
                alt="logo"
                width="120"
            /></a>
          </div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";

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
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    faPrint,
  },
  data: () => ({
    loading: false,
    heading: "SCHOOL ALUMNI REGISTRATION FORM",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
    print_form_status: true,
  }),
  methods: {
    getApplicantDetails() {
      this.loading = true;
      axios
        .get(route("alumni.details", { id: this.application_id }))
        .then((res) => {
          this.form = res.data.data;
        })
        .catch((err) => {
          if (err.response.status == 405) {
            this.print_form_status = false;
          }
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    printSection(id) {
      this.$htmlToPaper(id);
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
