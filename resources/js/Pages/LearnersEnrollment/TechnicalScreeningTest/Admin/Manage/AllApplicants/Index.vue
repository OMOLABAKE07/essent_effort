<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="card">
        <div class="card-header">
          Proccess Application for
          {{
            admission_data.admission &&
            admission_data.admission.session.session_name +
              " " +
              admission_data.admission.apptype.apptype_name
          }}
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col">
              <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title text-center">
                      <span class="text-primary">Public </span>
                      <span class="widget-numbers text-dark">{{
                        analytics_data.tot_pub
                      }}</span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7 pl-3"
                      style="border-left: 1px solid black"
                    >
                      <span
                        >Male -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ analytics_data.tot_pub_male }}</span
                        ></span
                      ><br />
                      <span
                        >Female
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ analytics_data.tot_pub_female }}</span
                        ></span
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title text-center">
                      <span class="text-primary">Private</span>
                      <span class="widget-numbers text-dark">{{
                        analytics_data.tot_priv
                      }}</span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7 pl-3"
                      style="border-left: 1px solid black"
                    >
                      <span
                        >Male
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{ analytics_data.tot_priv_male }}
                        </span></span
                      ><br />
                      <span
                        >Female
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{ analytics_data.tot_priv_female }}</span
                        ></span
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title text-center">
                      <span class="text-primary">Outside State</span>
                      <span class="widget-numbers text-dark">{{
                        analytics_data.tot_out
                      }}</span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7 pl-3"
                      style="border-left: 1px solid black"
                    >
                      <span
                        >Male -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ analytics_data.tot_out_male }}</span
                        ></span
                      ><br />
                      <span
                        >Female -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ analytics_data.tot_out_female }}</span
                        ></span
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title text-center">
                      <span class="text-primary">Total </span>
                      <span class="widget-numbers text-dark">{{
                        analytics_data.f_tot
                      }}</span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7 pl-3"
                      style="border-left: 1px solid black"
                    >
                      <span
                        >Male -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ analytics_data.tot_male }}</span
                        ></span
                      ><br />
                      <span
                        >Female -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ analytics_data.tot_female }}</span
                        ></span
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Filter By Admissions</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.admission_id"
                  @change="
                    getAllApplicant(filters);
                    getAnalyticsReport();
                  "
                >
                  <option value="">--select session--</option>
                  <option
                    v-for="adm in admissions"
                    :value="adm.id"
                    :key="adm.id"
                  >
                    {{
                      adm.session.session_name +
                      " " +
                      adm.admission_name +
                      " " +
                      adm.admission_name
                    }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Filter By Name</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="filters.form_number"
                  @change="
                    getAllApplicant(filters);
                    getAnalyticsReport();
                  "
                />
              </div>
            </div>
          </div>
          <hr />

          <div class="row">
            <VueElementLoading
              :active="loading"
              :text="loading_text"
              spinner="line-scale"
              color="var(--primary)"
            />

            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="3%">#</th>
                      <th class="text-center">Registration No.</th>
                      <th class="text-center">Student Info.</th>
                      <th class="text-center">Prev. School</th>
                      <th class="text-center">School Choice 1</th>
                      <th class="text-center">Form Submit status</th>
                      <th class="text-center">CE Score</th>
                      <th class="text-center">Admitted School</th>
                      <th class="text-center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(applicant, index) in applicants?.data"
                      :key="index"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>{{ applicant.form_number }}</td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="applicant?.user?.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  applicant?.user?.lname +
                                  " " +
                                  applicant?.user?.fname +
                                  " " +
                                  applicant?.user?.mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ applicant?.user?.sex }}<br />
                                {{ applicant?.user?.dob }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ applicant?.user?.userid }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>

                      <td>
                        <div
                          class="alert alert-danger"
                          v-if="applicant?.prev_sch_id == null"
                        >
                          {{ applicant?.prev_sch_name }}
                        </div>
                        <div v-else class="alert alert-success">
                          <div
                            class="widget-content p-0"
                            v-if="applicant?.prev_school"
                          >
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="applicant?.prev_school?.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    applicant &&
                                    applicant?.prev_school &&
                                    applicant?.prev_school?.school_name
                                  }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{
                                    applicant &&
                                    applicant?.prev_school &&
                                    applicant?.prev_school?.school_code
                                  }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        {{
                          applicant &&
                          applicant?.school_choice_one &&
                          applicant?.school_choice_one?.school_name
                        }}
                      </td>
                      <td>
                        <div
                          class="badge"
                          :class="{
                            'badge-success':
                              applicant?.form_submit_status == 'submitted',
                            'badge-info':
                              applicant?.form_submit_status == 'pending',
                          }"
                        >
                          {{ applicant?.form_submit_status }}
                        </div>
                      </td>
                      <td>{{ applicant?.ce_score }}</td>

                      <td>
                        <div v-if="applicant?.admitted_school != null">
                          {{
                            applicant &&
                            applicant?.admitted_school &&
                            applicant?.admitted_school?.school_name
                          }}
                        </div>
                        <div v-else>
                          <div class="alert alert-danger">
                            No Admitted School
                          </div>
                        </div>
                      </td>
                      <td>
                        <div
                          class="btn-actions-pane-right text-capitalize actions-icon-btn"
                        >
                          <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="
                                  has_permission('core.users.students.login_as')
                                "
                                @click="doLoginAs(applicant?.user)"
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Login As</span>
                              </button>
                            </div>

                            <div>
                              <a
                                :href="
                                  route(
                                    'learners_enrollment.technical_screening_test.client.form.print',
                                    { applicant_id: applicant?.id }
                                  )
                                "
                                v-if="
                                  applicant?.form_submit_status == 'submitted'
                                "
                                class="dropdown-item"
                                target="tabs"
                              >
                                <i
                                  class="pe-7s-gleam icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>View Form</span>
                              </a>
                            </div>
                            <div>
                              <a
                                :href="
                                  route(
                                    'learners_enrollment.technical_screening_test.client.form.index',
                                    { applicant_id: applicant?.id }
                                  )
                                "
                                v-if="
                                  applicant?.form_submit_status == 'submitted'
                                "
                                class="dropdown-item"
                                target="tabs"
                              >
                                <i
                                  class="pe-7s-gleam icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Edit Form</span>
                              </a>
                            </div>

                            <div
                              v-if="
                                applicant?.form_submit_status == 'submitted'
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('reverse-application');
                                  getCurrentData(applicant);
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Reverse Submission</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <pagination
            :links="applicants.links"
            v-on:fetchDataFrom="getNextPage($event)"
          ></pagination>
        </div>
      </div>
    </transition>

    <!-- create Application modal -->
    <b-modal
      id="reverse-application"
      size="lg"
      hide-footer
      title="Reverse Applicant Submission."
    >
      <form @submit.prevent="reverse">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-body" v-if="current.user">
          <div class="">
            <div>
              <div class="row">
                <div class="col-md-3">
                  <img :src="current.user.image" alt="" class="w-100" />
                </div>
                <div class="col-md-9">
                  <table class="table table-bordered table-sm">
                    <tr>
                      <th>Fullname</th>
                      <th>
                        {{
                          current.user.lname +
                          " " +
                          current.user.fname +
                          " " +
                          current.user.mname
                        }}
                      </th>
                    </tr>
                    <tr>
                      <th>Date of Birth</th>
                      <th>{{ current.user.dob }}</th>
                    </tr>
                    <tr>
                      <th>Address</th>
                      <th>{{ current.user.address }}</th>
                    </tr>
                    <tr>
                      <th>School Name</th>
                      <th>{{ current.user.school_name }}</th>
                    </tr>
                    <tr>
                      <th>Gender</th>
                      <th>{{ current.user.sex }}</th>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="alert alert-info">
                Please enter the alphanumeric code displayed on the screen to
                proceed to the next stage.

                <strong> {{ generated_code }} </strong>
                <br />
                <br />
                <div class="col-md-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Enter Above Code here</span
                      >
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="form.generated_code"
                      required
                    />
                  </div>
                </div>
              </div>
            </div>
            <div class="d-block text-right card-footer col-md-12">
              <button
                type="button"
                class="mr-2 btn btn-link btn-sm"
                @click="closeMe"
              >
                Cancel
              </button>
              <button type="submit" class="btn btn-primary btn-sm">
                Yes!, Reverse
              </button>
            </div>
          </div>
        </div>
      </form>
    </b-modal>
  </div>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Link,
    Pagination,
    VuePerfectScrollbar,
  },

  data() {
    return {
      loading: false,
      loading_text: "",
      filters: {
        admission_id: 0,
      },
      current: {},
      form: {},
      admissions: {},
      admission_data: {},
      applicants: {},
      slected_data: {},
      generated_code: {},
      analytics_data: {},
      settings: {
        // maxScrollbarLength: 60
      },
    };
  },
  methods: {
    getAllCEAdmission() {
      this.loading = true;
      this.loading_text = "fetching Admissions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.get_all_paginated_admission",
            { fetch_type: "non-paginated" }
          )
        )
        .then((res) => {
          this.admissions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getAnalyticsReport() {
      this.loading = true;
      this.loading_text = "fetching data please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.manage.get_analytics",
            { admission_id: this.filters.admission_id }
          )
        )
        .then((res) => {
          this.analytics_data = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getAllApplicant(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "Fetching you applicantions record. Please wait... ";
      let uri = url
        ? url
        : route(
            "learners_enrollment.technical_screening_test.admin.manage.all_applicant"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.applicants = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title: "Login As " + rec.lname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: rec,
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    reverse() {
      if (this.form.generated_code !== this.generated_code) {
        return this.$swal("Cancelled", "Incorrect Input", "info");
      }
      this.loading = true;
      this.loading_text = "Please wait..";
      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.admin.manage.reverse"
          ),
          this.current
        )
        .then((res) => {
          this.getAllApplicant(this.filters);
          toastr["success"]("Operation Successful", "Success");
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
          this.closeMe();
        });
    },
    getCurrentData(data) {
      this.current = data;
    },
    setSelectedItem(d) {
      this.slected_data = d;
    },
    getNextPage(k) {
      this.getAllApplicant(this.filters, k);
    },
    generateRandomString(length) {
      var result = "";
      var characters =
        "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
      for (var i = 0; i < length; i++) {
        result += characters.charAt(
          Math.floor(Math.random() * characters.length)
        );
      }
      return result;
    },
    closeMe() {
      this.$bvModal.hide("reverse-application");
    },
  },

  mounted() {
    this.generated_code = this.generateRandomString(8);
    this.getAllCEAdmission();
    this.getAllApplicant();
    this.getAnalyticsReport();
  },
};
</script>

<style>
.scroll-area {
  position: relative;
  margin: auto;
  width: 400px;
  height: 300px;
}

strong {
  /* display: block; */
  font-size: 20px;
  font-style: oblique;
  background: lightgrey;
  padding: 7px;
  border-radius: 7px;
}
</style>
