<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Print Slip
              </div>
              <div class="ml-auto pr-3">
                <button class="btn btn-secondary" @click="printSection('printArea')">
                  <i class="fas fa-print"></i> Print Slip
                </button>
              </div>
            </div>
            <div class="card-body">
              <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
              <div class="container p-2" id="printArea">
                <div class="row">
                  <div class="col-sm-1">
                    <div class="logo">
                      <img src="https://ogsera.ogunstate.gov.ng/assets/web_assets/img/Ogun.png" alt="" height="120px" />
                    </div>
                  </div>
                  <div class="col-sm-11">
                    <div class="first-text text-center">
                      <h3 style="color: green; font-weight: bold">
                        MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                      </h3>
                      <p class="others">
                        Screening Test Slip for Ogun State Teaching Experience
                        Acquisition Channel
                      </p>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <h3 class="info pt-2">
                      <!-- A. Candidate`s Personal Details -->
                      <span class="d-block text-center mx-auto" style="font-weight: 900;">{{ form?.userid }}</span>
                    </h3>
                    <h3 class="info pt-2 pb-3 text-center" v-if="form?.centre && form.batch != 3">
                      <!-- A. Candidate`s Personal Details -->
                      <span class="text-center mx-auto" style="font-weight: 900; font-size: 25px;">Centre:</span>
                      <span class="text-center mx-auto" style="font-weight: 900; font-size: 25px;">{{ form?.centre &&
                        form?.centre?.centres?.centre_name }}
                      </span>
                    </h3>
                    <!-- <h3 class="info pt-2 pb-3 text-center" v-else>
                      <span class="text-center mx-auto" style="font-weight: 900; font-size: 25px;">Centre:</span>
                      <span class="text-center mx-auto" style="font-weight: 900; font-size: 25px;"> BATCH 2
                      </span>
                    </h3> -->

                    <div class="table-responsive">
                      <!-- <div class="mb-1" style="float: right;display: flex;align-items: center;">
                        <span class="text-center" style="font-weight: 800; font-size: 35px;">Test Score:</span>
                        <span class="text-center ml-1" style="font-weight: 500; font-size:7rem;">
                          {{ form.teach_qualification && form.teach_qualification.test_score ?
                            form.teach_qualification.test_score : 'NS/IS' }}
                        </span>
                      </div> -->
                      <div class="row">
                        <div class="col-md-8">
                          <table class="table table-hover table-bordered table-sm">
                            <tbody>
                              <tr>
                                <td rowspan="7" width="20%">
                                  <img :src="form?.image" alt="img logo" height="200px" width="200px" />
                                </td>
                                <td colspan="2">
                                  <b>Fullname :</b>
                                  {{ form?.lname | capitalize }} &nbsp;
                                  {{ form?.fname }} &nbsp;
                                  {{ form?.mname }}
                                </td>
                              </tr>
                              <tr>
                                <td width="50%">
                                  <b>Date of Birth :</b>
                                  {{ form?.dob }}
                                </td>
                                <!-- <td width="50%" s rowspan="4">
                              <b style="font-size: 1.5rem;"> Seat Number :</b>
                              <h1 style="font-size:8rem; color:black;" v-if="form.centre">
                                {{ form.centre.sit_no }}
                              </h1>
                            </td> -->

                              </tr>
                              <tr>
                                <td>
                                  <b>State Of Origin :</b>
                                  {{ form?.lga && form?.lga?.state?.stname }}
                                </td>
                              </tr>
                              <tr>
                                <td>
                                  <b>phone :</b>
                                  {{ form?.phone }}
                                </td>
                              </tr>
                              <tr>
                                <td>
                                  <b>Agency:</b>
                                  {{
                                  form?.teach_qualification &&
                                  form?.teach_qualification?.category_choice
                                  }}
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                        <div class="col-md-4">
                          <div class="text-center" style="margin-top: 40px;">
                            <div class="text-center" style="font-weight: 800; font-size: 25px;">Test
                              Score</div>
                            <div class="text-center ml-1" style="font-weight: 500; font-size:5rem;">
                              {{ form?.teach_qualification && form?.teach_qualification?.test_score
                                ? form?.teach_qualification?.test_score + '%'
                                : 'NS/IS' }}
                            </div>

                          </div>

                        </div>
                      </div>
                      <!-- <div>
                        <span class="text-center mx-auto" style="font-weight: 800; font-size: 20px;">Note: </span>
                        <span class="text-center mx-auto" style="font-size: 17px;">NS/IS = No Score or Irregular
                          Shading</span>
                      </div> -->
                    </div>
                  </div>
                </div>
              </div>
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
  props: [],
  components: {
    PageTitle,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    faPrint,
  },
  data: () => ({
    loading: false,
    heading: "OgunTEACh Application Form",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
    score_info: {},
    test_result: "",
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    getDetails() {
      this.loading = true;
      axios
        .post(route("ogun_teach.get_form_user_details"))
        .then((res) => {
          this.form = res.data.prospective_teachers;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getScoreDetails() {
      this.loading = true;
      axios
        .get(route("ogun_teach.getScoreInfo"))
        .then((res) => {
          this.score_info = res.data;
        })
        .catch((err) => {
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
    this.getDetails();
    this.getScoreDetails();
    this.test_result = this.$page.props.auth.user.teach_qualification.test_result;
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

.score-table {
  font-size: 22px;
}

td {
  font-size: 1.12rem;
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

  li {
    font-size: 18px !important;
  }
}
</style>
