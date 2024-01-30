<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div>
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="row">
        <div class="col-md-3">
          <div class="card-shadow mb-3 widget-chart widget-chart2 card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="text-dark text-center">
                  <div class="text-muted text-left opacity-6">
                    <strong class="text-dark h4">Total Applicants</strong>
                  </div>
                  <h3
                    class="mt-1 text-bold font-weight-bold mb-0 text-left"
                    style="
                      letter-spacing: 4px;
                      font-size: 45px;
                      font-weight: 700;
                    "
                  >
                    {{
                      analytics.total_applicants
                        ? Number(analytics.total_applicants).toLocaleString()
                        : "0"
                    }}
                  </h3>
                </div>
                <div class="widget-chart-flex mt-2">
                  <div class="widget-title opacity-7 pr-2">
                    <span class="text-primary">
                      Male .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{ Number(analytics.total_male).toLocaleString() }}
                      </span>
                    </span>
                  </div>
                  <div
                    class="widget-title opacity-7 pl-2"
                    style="border-left: 1px solid black"
                  >
                    <span class="text-primary">
                      Female .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{ Number(analytics.total_female).toLocaleString() }}
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-shadow mb-3 widget-chart widget-chart2 card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="text-dark text-center">
                  <div class="text-muted text-left opacity-6">
                    <strong class="text-dark h4">Total Pending</strong>
                  </div>
                  <h3
                    class="mt-1 text-bold font-weight-bold mb-0 text-left"
                    style="
                      letter-spacing: 4px;
                      font-size: 45px;
                      font-weight: 700;
                    "
                  >
                    {{
                      analytics.total_pending_applicants
                        ? Number(
                            analytics.total_pending_applicants
                          ).toLocaleString()
                        : "0"
                    }}
                  </h3>
                </div>
                <div class="widget-chart-flex mt-2">
                  <div class="widget-title opacity-7 pr-2">
                    <span class="text-primary">
                      Male .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{
                          Number(analytics.total_pending_male).toLocaleString()
                        }}
                      </span>
                    </span>
                  </div>
                  <div
                    class="widget-title opacity-7 pl-2"
                    style="border-left: 1px solid black"
                  >
                    <span class="text-primary">
                      Female .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{
                          Number(
                            analytics.total_pending_female
                          ).toLocaleString()
                        }}
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-shadow mb-3 widget-chart widget-chart2 card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="text-dark text-center">
                  <div class="text-muted text-left opacity-6">
                    <strong class="text-dark h4">Total Approved</strong>
                  </div>
                  <h3
                    class="mt-1 text-bold font-weight-bold mb-0 text-left"
                    style="
                      letter-spacing: 4px;
                      font-size: 45px;
                      font-weight: 700;
                    "
                  >
                    {{
                      analytics.total_approved_applicants
                        ? Number(
                            analytics.total_approved_applicants
                          ).toLocaleString()
                        : "0"
                    }}
                  </h3>
                </div>
                <div class="widget-chart-flex mt-2">
                  <div class="widget-title opacity-7 pr-2">
                    <span class="text-primary">
                      Male .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{
                          Number(analytics.total_approved_male).toLocaleString()
                        }}
                      </span>
                    </span>
                  </div>
                  <div
                    class="widget-title opacity-7 pl-2"
                    style="border-left: 1px solid black"
                  >
                    <span class="text-primary">
                      Female .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{
                          Number(
                            analytics.total_approved_female
                          ).toLocaleString()
                        }}
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-shadow mb-3 widget-chart widget-chart2 card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="text-dark text-center">
                  <div class="text-muted text-left opacity-6">
                    <strong class="text-dark h4">Total Enrolled</strong>
                  </div>
                  <h3
                    class="mt-1 text-bold font-weight-bold mb-0 text-left"
                    style="
                      letter-spacing: 4px;
                      font-size: 45px;
                      font-weight: 700;
                    "
                  >
                    {{
                      analytics.total_approved_enrolled
                        ? Number(
                            analytics.total_approved_enrolled
                          ).toLocaleString()
                        : "0"
                    }}
                  </h3>
                </div>
                <div class="widget-chart-flex mt-2">
                  <div class="widget-title opacity-7 pr-2">
                    <span class="text-primary">
                      Male .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{
                          Number(analytics.total_enrolled_male).toLocaleString()
                        }}
                      </span>
                    </span>
                  </div>
                  <div
                    class="widget-title opacity-7 pl-2"
                    style="border-left: 1px solid black"
                  >
                    <span class="text-primary">
                      Female .-
                      <span
                        class="widget-numbers text-danger d-block"
                        style="
                          font-weight: 500;
                          font-size: 12px;
                          display: inline !important;
                        "
                      >
                        {{
                          Number(
                            analytics.total_enrolled_female
                          ).toLocaleString()
                        }}
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- <div class="col-md-3">
					<div class="card-shadow mb-3 widget-chart widget-chart2 card">
						<div class="widget-content p-0 w-100">
							<div class="widget-content-outer">
								<div class="text-dark text-center">
									<div class="text-muted text-left opacity-6">
										<strong class="text-dark h4">Total Declined</strong>
									</div>
									<h3 class="mt-1 text-bold font-weight-bold mb-0 text-left"
										style="letter-spacing: 4px; font-size: 45px; font-weight: 700">
										{{ analytics.total_applicants?
											Number(analytics.total_applicants).toLocaleString() : '0' }}
									</h3>
								</div>
								<div class="widget-chart-flex mt-2">
									<div class="widget-title opacity-7 pr-2">
										<span class="text-primary">
											Male .-
											<span class="widget-numbers text-danger d-block"
												style="font-weight: 500; font-size: 12px; display: inline !important;">
												{{ Number(analytics.total_male).toLocaleString() }}
											</span>
										</span>
									</div>
									<div class="widget-title opacity-7 pl-2" style="border-left: 1px solid black;">
										<span class="text-primary">
											Female .-
											<span class="widget-numbers text-danger d-block"
												style="font-weight: 500; font-size: 12px; display: inline !important;">
												{{ Number(analytics.total_female).toLocaleString() }}
											</span>
										</span>
									</div>
								</div>
								</div>
						</div>
					</div>
				</div> -->
      </div>
      <div class="card">
        <div class="card-header"></div>
        <div class="card-body">
          <div class="row my-3">
            <div class="col-md-4">
              <!-- <small class="text-muted">Filter by lgas</small> -->
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Lgas</span>
                </div>
                <select
                  name="lgas"
                  v-model="filters.lga"
                  @change="allApplicants(filters)"
                  id=""
                  class="form-control custom-select"
                >
                  <option value="">--select--</option>
                  <option v-for="(lg, i) in lgas" :key="i" :value="lg.id">
                    {{ lg.lganame }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <!-- <small class="text-muted">Filter by lgas</small> -->
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Category.</span>
                </div>
                <select
                  name="lgas"
                  v-model="filters.cat"
                  id=""
                  @change="allApplicants(filters)"
                  class="form-control custom-select"
                >
                  <option value="">--select cateogry--</option>
                  <option value="SUBEB">SUBEB</option>
                  <option value="TESCOM">TESCOM</option>
                  <option value="TECHNICAL">TECHNICAL</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="input-group">
                <input
                  type="text"
                  v-model="filters.search"
                  class="form-control"
                  id=""
                  placeholder="Search by Name"
                />
                <div class="input-group-append">
                  <button
                    class="btn btn-primary"
                    @click="allApplicants(filters)"
                  >
                    search
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered table-sm">
              <thead>
                <tr>
                  <th width="5%">S/N</th>
                  <th width="20%">Applicant's Info</th>
                  <th width="3%">Qualifications</th>
                  <th width="5%">Category</th>
                  <th width="6%">Subject(Major)</th>
                  <th width="6%">Subject(Minor)</th>
                  <th width="6%">Profile Status</th>
                  <th width="6%">Enrolled</th>
                  <th width="5%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(p, i) in prospective_teachers.data" :key="i">
                  <td>{{ i + 1 }}</td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                            <div class="avatar-icon">
                              <img :src="p && p.image" alt="Avatar" />
                            </div>
                          </div>
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ p.lname + " " + p.fname + " " + p.mname }}
                          </div>
                          <div class="widget-subheading">
                            {{ p.email }}
                          </div>
                          <div class="widget-subheading">
                            {{ p.phone }}
                          </div>
                          <div class="widget-subheading">
                            {{ p.sex }} {{ p.religion }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="widget-heading">
                            <div class="badge badge-danger">
                              {{ p.userid }}
                            </div>
                          </div>
                          <div class="widget-subheading">
                            {{ p.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="text-center">
                      <i
                        class="fa fa-eye fa-2x text-center"
                        style="cursor: pointer"
                        @click="
                          current = p;
                          $bvModal.show('qualifications');
                        "
                        aria-hidden="true"
                        data-toggle="tooltip"
                        title="View Qualifications"
                      ></i>
                    </div>
                    <!-- <div class="btn btn-sm btn-secondary text-center" @click="current = p; $bvModal.show('qualifications');">view qualification</div> -->
                  </td>
                  <td>
                    {{
                      p.teach_qualification &&
                      p.teach_qualification.category_choice
                    }}
                  </td>
                  <td>
                    {{
                      p.teach_qualification &&
                      p.teach_qualification.major_subject.subject_name
                    }}
                  </td>
                  <td>
                    {{
                      p.teach_qualification &&
                      p.teach_qualification.minor_subject.subject_name
                    }}
                  </td>
                  <td>
                    <div
                      class="badge mb-3"
                      :class="{
                        'badge-success':
                          p.teach_qualification &&
                          p.teach_qualification.profile_complete === 'true',
                        'badge-danger':
                          p.teach_qualification &&
                          p.teach_qualification.profile_complete === 'false',
                      }"
                    >
                      {{
                        p.teach_qualification &&
                        p.teach_qualification.profile_complete == "true"
                          ? "Completed"
                          : "Not Completed"
                      }}
                    </div>
                  </td>
                  <td>
                    <div
                      class="badge mb-3"
                      :class="{
                        'badge-success':
                          p.teach_qualification &&
                          p.teach_qualification.is_enrolled === 'true',
                        'badge-danger':
                          p.teach_qualification &&
                          p.teach_qualification.is_enrolled === 'false',
                        'badge-danger': p.teach_qualification == null,
                      }"
                    >
                      {{
                        p.teach_qualification &&
                        p.teach_qualification.is_enrolled == "true"
                          ? "Enrolled"
                          : "Not Enrolled"
                      }}
                    </div>
                  </td>
                  <td>
                    <div
                      class="btn-actions-pane-right text-capitalize actions-icon-btn"
                    >
                      <!-- v-if="stu.learner_id = ''" -->
                      <b-dropdown
                        toggle-class="btn-icon btn-icon-only"
                        variant="link"
                        right
                      >
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        <div
                          v-if="
                            p.teach_qualification &&
                            p.teach_qualification.profile_complete
                          "
                        >
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="ReverseQualification(p.id)"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span>Reverse Application</span>
                          </button>
                        </div>
                        <div>
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="ResetPassword(p.id)"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span>Reset Password</span>
                          </button>
                        </div>
                        <div v-if="!p.userid">
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="OGTNumber(p.id)"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span>Generate OGTNumber</span>
                          </button>
                        </div>

                        <div>
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="
                              $bvModal.show('enroll');
                              enrolTeacher(p);
                            "
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span>Enrol Teacher</span>
                          </button>
                        </div>
                        <div>
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="
                              $bvModal.show('edit-teach-applicant-detail');
                              editTeachApp(p);
                            "
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span>Edit</span>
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
        <div class="card-footer">
          <div class="ml-auto">
            <pagination
              :links="prospective_teachers.links"
              v-on:fetchDataFrom="getNextPage($event)"
            >
            </pagination>
          </div>
        </div>
      </div>
      <b-modal
        id="edit-teach-applicant-detail"
        size="xl"
        hide-footer
        :title="`Edit Qualifications of ${
          current.lname + ' ' + current.fname + ' ' + current.mname
        }`"
      >
        <EditTeachApplicant :my_modal="this.$bvModal" :current="current" @refresh="allApplicants(filters)" />
      </b-modal>

      <b-modal
        id="qualifications"
        size="xl"
        hide-footer
        :title="`View Qualifications of ${
          current.lname + ' ' + current.fname + ' ' + current.mname
        }`"
      >
        <Qualification :my_modal="this.$bvModal" :current="current" />
      </b-modal>

      <b-modal
        id="enroll"
        size="md"
        hide-footer
        :title="`Enrol ${applicant_name} to a school `"
      >
        <Enroll
          :my_modal="this.$bvModal"
          :current="setUserId"
          @enrolled="allApplicants(filters)"
        />
      </b-modal>
    </div>
  </div>
</template>

<script>
import Qualification from "./ViewQualification.vue";
import EditTeachApplicant from "./Partials/Edit.vue";
import Enroll from "./EnrollTeacherToSchool.vue";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import Sparkline from "vue-sparklines";
import VueCircle from "vue2-circle-progress";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";

import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faTh);
export default {
  components: {
    PageTitle,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    VueCircle,
    Sparkline,
    Pagination,
    Qualification,
    Enroll,
    EditTeachApplicant
  },
  data: () => ({
    heading: "OgunTEACh",
    subheading: "",
    icon: "pe-7s-graph icon-gradient bg-ripe-malin",
    loading: false,
    prospective_teachers: {},
    current: {},
    sessions: {},
    filters: {},
    lgas: {},
    form: {},
    analytics: {},
    setUserId: "",
    schools: {},
  }),
  methods: {
    editTeachApp(data){
    this.current = data;
    },
    getLgas() {
      axios
        .get("/api/moest/lgas")
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    getNextPage(k) {
      this.allApplicants(this.filters, k);
    },
    allApplicants(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("ogun_teach.admin.all_applicants");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.prospective_teachers = res.data.prospective_teachers;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics() {
      this.loading = true;
      axios
        .post(this.route("ogun_teach.admin.analytics"))
        .then((res) => {
          this.analytics = res.data;
          // this.prospective_teachers = res.data.prospective_teachers;
        })
        .catch((err) => {
          // toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    ReverseQualification(id) {
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(
              this.route("ogun_teach.admin.reverse-application", { id: id })
            )
            .then((res) => {
              toastr.success("Action successful");

              // this.prospective_teachers = res.data.prospective_teachers;
            })
            .catch((err) => {
              // toastr.error("Unable to fetch lga, try again later");
            })
            .finally(() => {
              this.getAnalytics();
              this.allApplicants();
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    ResetPassword(id) {
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(this.route("ogun_teach.admin.reset-password", { id: id }))
            .then((res) => {
              toastr.success("Action successful");

              // this.prospective_teachers = res.data.prospective_teachers;
            })
            .catch((err) => {
              // toastr.error("Unable to fetch lga, try again later");
            })
            .finally(() => {
              this.allApplicants();
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    enrolTeacher(user) {
      this.setUserId = user.id;
      this.applicant_name = user.lname + " " + user.fname + " " + user.mname;
      console.log(this.setUserId);
    },
    OGTNumber(id) {
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(this.route("ogun_teach.admin.generate-ogtnumber", { id: id }))
            .then((res) => {
              toastr.success("Action successfull");

              // this.prospective_teachers = res.data.prospective_teachers;
            })
            .catch((err) => {
              // toastr.error("Unable to fetch lga, try again later");
            })
            .finally(() => {
              this.loading = false;
              this.allApplicants();
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  mounted() {
    this.allApplicants();
    this.getLgas();
    this.getAnalytics();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scope>
table td {
  vertical-align: middle !important;
}

.analytics-circle {
  width: 78px;
  border-radius: 50%;
  background: gray;
  height: 76px;
}

/* .btn-primary {
      background: blue;
    } */

.fixed_height {
  height: 360px;
}

.card-big {
  background: rgba(0, 0, 255, 0.801);
}

@media screen and (max-width: 700px) {
  .fixed_height {
    height: auto;
  }

  .analytics-circle {
    margin: 0 auto;
  }
}
</style>
