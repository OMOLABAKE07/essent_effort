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
      <div class="row mb-4">
        <!-- <div class="col-md-3">
					<div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
						<div class="widget-content p-0 w-100">
							<div class="widget-content-outer">
								<div class="widget-content-left fsize-1 mb-3">
									<div class="text-muted text-center opacity-6">
										<strong class="text-dark h4">Total Schools</strong>
									</div>
								</div>

								<div class="text-center">
									<h1>
										{{ Number(total_school).toLocaleString() }}
									</h1>
								</div>
								<div class="widget-content-left fsize-1">
									<div class="text-muted text-center opacity-6">
										<span class="text-dark">
											<strong></strong>
										</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
						<div class="widget-content p-0 w-100">
							<div class="widget-content-outer">
								<div class="widget-content-left fsize-1 mb-3">
									<div class="text-muted text-center opacity-6">
										<strong class="text-dark h4">Total Learners</strong>
									</div>
								</div>

								<div class="text-center">
									<h1>
										{{ Number(total_learners).toLocaleString() }}
									</h1>
								</div>
								<div class="widget-content-left fsize-1">
									<div class="text-muted text-center opacity-6">
										<span class="text-dark">
											<strong></strong>
										</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div> -->
        <!-- <div class="col-md-3">
					<div class="card mb-3 widget-content">
						<div class="card-header">
							<small>Lin Request</small>
						</div>
						<div class="card-body">
							<p>Schools</p>
							<div class="progress">
								<div class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="25"
									aria-valuemin="0" aria-valuemax="100"> {{ total_school }}</div>
							</div>
							<p>Total Learners</p>
							<div class="progress">
								<div class="progress-bar bg-info" role="progressbar" style="width: 100%" aria-valuenow="25"
									aria-valuemin="0" aria-valuemax="100"> {{ total_learners }}</div>
							</div>
						</div>
						<div class="widget-content-wrapper">
							<div class="widget-content-left">
								<div class="widget-heading">Total Schools</div>
							</div>
							<div class="widget-content-right">
								<div class="widget-numbers text-success">
									<span> {{ total_school }} </span>
								</div>
							</div>
						</div>
					</div>
				</div> -->
        <div class="col-md-4">
          <div
            class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">LIN Requests</strong>
                  </div>
                </div>
                <span class="text-dark"
                  >Schools : (<strong>{{
                    Number(total_school).toLocaleString()
                  }}</strong
                  >)</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ 100 }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="100 + '%'"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="'width:' + 100 + '%'"
                      ></div>
                    </div>
                  </div>
                </div>
                <span class="text-dark"
                  >Learners : (<strong>{{
                    Number(total_learners).toLocaleString()
                  }}</strong
                  >)</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ 100 }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="100 + '%'"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="'width:' + 100 + '%'"
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div
            class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">LIN Processed</strong>
                  </div>
                </div>
                <span class="text-dark"
                  >Schools : (<strong
                    >{{ Number(total_approved_school).toLocaleString() }} out of
                    {{ Number(total_school).toLocaleString() }} Approved</strong
                  >)</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ total_approved_school_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="total_approved_school_percentage + '%'"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' + total_approved_school_percentage + '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <span
                  class="text-dark"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-approve')"
                  >Learners : (<strong
                    >{{
                      Number(
                        analytics && analytics.tot_approved_lin
                      ).toLocaleString()
                    }}
                    out of
                    {{
                      Number(analytics.tot_lin_request).toLocaleString()
                    }}
                    Approved</strong
                  >)</span
                >
                <div
                  class="widget-content-wrapper"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-approve')"
                >
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ analytics.tot_approved_lin_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          analytics.tot_approved_lin_percentage + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' + analytics.tot_approved_lin_percentage + '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div
            class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">LIN Processed</strong>
                  </div>
                </div>
                <span
                  class="text-dark"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-rej')"
                  >Learners : (<strong
                    >{{
                      Number(analytics.tot_rejected_lin).toLocaleString()
                    }}
                    out of
                    {{
                      Number(analytics.tot_lin_request).toLocaleString()
                    }}
                    Rejected</strong
                  >)</span
                >
                <div
                  class="widget-content-wrapper"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-rej')"
                >
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ analytics.tot_rejected_lin_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          analytics.tot_rejected_lin_percentage + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' + analytics.tot_rejected_lin_percentage + '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <span
                  class="text-dark"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-pend')"
                  >Learners : (<strong
                    >{{
                      Number(analytics.tot_pending_lin).toLocaleString()
                    }}
                    out of
                    {{
                      Number(analytics.tot_lin_request).toLocaleString()
                    }}
                    Pending</strong
                  >)</span
                >
                <div
                  class="widget-content-wrapper"
                  style="cursor: pointer"
                  @click="$bvModal.show('view-all-student-analytic-pend')"
                >
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ analytics.tot_pending_lin_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          analytics.tot_pending_lin_percentage + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' + analytics.tot_pending_lin_percentage + '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- <div class="col-md-3">
					<div class="card mb-3 widget-content">
						<div class="widget-content-wrapper">
							<div class="widget-content-left">
								<div class="widget-heading">Total LIN Request</div>
							</div>
							<div class="widget-content-right">
								<div class="widget-numbers text-success">
									<span> {{ total_learners }} </span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card mb-3 widget-content" style="cursor: pointer"
						@click="$bvModal.show('view-all-student-analytic-approve')">
						<div class="widget-content-wrapper">
							<div class="widget-content-left">
								<div class="widget-heading">Total Approved LIN</div>
							</div>
							<div class="widget-content-right">
								<div class="widget-numbers text-success">
									<span> {{ analytics.tot_approved_lin }} </span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card mb-3" style="cursor: pointer" @click="$bvModal.show('view-all-student-analytic-pend')">
						<div class="widget-content-wrapper">
							<div class="widget-content-left">
								<div class="widget-heading">Total Pending LIN</div>
							</div>
							<div class="widget-content-right">
								<div class="widget-numbers text-warning">
									<span>{{ analytics.tot_pending_lin }}</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card mb-3 widget-content" style="cursor: pointer"
						@click="$bvModal.show('view-all-student-analytic-rej')">
						<div class="widget-content-wrapper">
							<div class="widget-content-left">
								<div class="widget-heading">Total Rejected LIN</div>
							</div>
							<div class="widget-content-right">
								<div class="widget-numbers text-danger">
									<span>{{ analytics.tot_rejected_lin }}</span>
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
            <div class="col-md-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.session_id"
                >
                  <option value="">--select session--</option>
                  <option v-for="s in sessions" :value="s.id" :key="s.id">
                    {{ s.session_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <!-- <small class="text-muted">Filter by lgas</small> -->
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Lgas</span>
                </div>
                <select
                  name="lgas"
                  v-model="filters.lga"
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
            <div class="col-md-2">
              <!-- <small class="text-muted">Filter by lgas</small> -->
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Cat.</span>
                </div>
                <select
                  name="lgas"
                  v-model="filters.sch_cat"
                  id=""
                  class="form-control custom-select"
                >
                  <option value="">--select--</option>
                  <option value="public">Public</option>
                  <option value="private">Private</option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="input-group">
                <input
                  type="text"
                  v-model="filters.search"
                  class="form-control"
                  id=""
                  placeholder="Search by school code"
                />
                <div class="input-group-append">
                  <button class="btn btn-primary" @click="getSchools(filters)">
                    search
                  </button>
                </div>
              </div>
            </div>
            <div
              class="col-md-1"
              v-if="filters.session_id != '' && filters.lga != ''"
            >
              <button
                class="btn btn-alternate btn-block"
                @click="getSchools(filters), getAnalytics(filters)"
              >
                Fetch
              </button>
            </div>
          </div>
          <div v-if="filters.session_id == '' || filters.lga == ''">
            <div class="alert alert-warning text-center">
              Select filters and click on "Fetch" to get record
            </div>
          </div>
          <div v-else>
            <div
              class="table-responsive"
              v-if="schools && schools.data && schools.data.length > 0"
            >
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <td>S/N</td>
                    <td>School Name</td>
                    <td>No. of Learners</td>
                    <td>Verified Learners</td>
                    <td>Learners With LIN</td>
                    <td>Action</td>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(s, i) in schools.data" :key="s.id">
                    <td>{{ i + 1 }}</td>
                    <td>{{ s.school_name }} ( {{ s.school_code }} )</td>
                    <td>{{ s.learners_count }}</td>
                    <td>{{ s.verified_learners }}</td>
                    <td>{{ s.learners_withlin }}</td>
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
                              @click="processLearner(s)"
                            >
                              <i
                                class="pe-7s-note icon-gradient bg-grow-early mr-2"
                              ></i>
                              <span>Process LIN</span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else>
              <div class="alert alert-info text-center">No record found</div>
            </div>
          </div>
        </div>
        <div class="text-right card-footer">
          <pagination
            :links="schools.links"
            v-on:fetchDataFrom="getNextPage($event)"
          ></pagination>
        </div>
      </div>
    </div>
    <b-modal
      v-if="current"
      id="approve"
      size="xl"
      hide-footer
      :title="`Process Learners of ${current.school_name}`"
    >
      <Approve :my_modal="this.$bvModal" :school="current" :filters="filters" />
    </b-modal>
    <b-modal
      size="lg"
      id="view-all-student-analytic-approve"
      hide-footer
      :title="'Approved Learners'"
    >
      <div>
        <!-- {{ anal_student }} -->
        <div v-if="anal_student_ap.length > 0">
          <!-- {{ anal_student }} -->
          <div>
            <table class="table table-striped">
              <tbody>
                <tr v-for="(stu, i) in anal_student_ap" :key="i">
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.sex }} {{ stu.religion }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="widget-heading">
                            <div class="badge badge-danger">
                              {{ stu.learner_id }}
                            </div>
                          </div>
                          <div class="widget-subheading">
                            {{ stu.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="alert alert-info text-center" v-else>
          <h3>No record found</h3>
        </div>
      </div>
    </b-modal>
    <b-modal
      size="lg"
      id="view-all-student-analytic-pend"
      hide-footer
      :title="'Pending Learners'"
    >
      <div>
        <div v-if="anal_student_pend.length > 0">
          <!-- {{ anal_student_pend }} -->
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <tbody>
                <tr v-for="(stu, i) in anal_student_pend" :key="i">
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.sex }} {{ stu.religion }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="widget-heading">
                            <div class="badge badge-danger">
                              {{ stu.learner_id }}
                            </div>
                          </div>
                          <div class="widget-subheading">
                            {{ stu.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="alert alert-info text-center" v-else>
          <h3>No record found</h3>
        </div>
      </div>
    </b-modal>
    <b-modal
      size="lg"
      id="view-all-student-analytic-rej"
      hide-footer
      :title="'Rejected Learners'"
    >
      <div>
        <!-- {{ anal_student }} -->
        <div v-if="anal_student_rej.length > 0">
          <!-- {{ anal_student }} -->
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <tbody>
                <tr v-for="(stu, i) in anal_student_rej" :key="i">
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                          </div>
                          <div class="widget-subheading">
                            {{ stu.sex }} {{ stu.religion }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="widget-heading">
                            <div class="badge badge-danger">
                              {{ stu.learner_id }}
                            </div>
                          </div>
                          <div class="widget-subheading">
                            {{ stu.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="alert alert-info text-center" v-else>
          <h3>No record found</h3>
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import Sparkline from "vue-sparklines";
import VueCircle from "vue2-circle-progress";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faTh);
import Approve from "./Partials/Approve.vue";
export default {
  components: {
    PageTitle,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    VueCircle,
    Sparkline,
    Approve,
    Pagination,
  },
  data: () => ({
    heading: "Process LIN",
    subheading: "",
    icon: "pe-7s-graph icon-gradient bg-ripe-malin",
    current: {},
    filters: {
      session_id: "",
      lga: "",
    },
    sessions: {},
    schools: {},
    current: null,
    loading: false,
    analytics: {},
    lgas: {},
    anal_student_ap: {},
    anal_student_pend: {},
    anal_student_rej: {},
    total_school: "",
    total_learners: "",
    total_approved_school: "",
    total_approved_school_percentage: "",
    currentPg: null,
  }),
  methods: {
    async processLearner(s) {
      await this.setValue(s);
      this.$bvModal.show("approve");
    },
    async setValue(data) {
      this.current = data;
    },
    getNextPage(k) {
      this.getSchools(this.filters, k);
      this.currentPg = k;
    },
    getAllSessions() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.sessions = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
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
    getSchools(filters = null, url = false) {
      filters = this.filters ?? filters;
      this.loading = true;
      let uri = url ? url : route("lin_manager.admin.getschools");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.getAnalytics();
          this.schools = res.data.schools;
          this.total_school = res.data.total_school;
          this.total_approved_school = res.data.data.approved_schools_count;
          this.total_approved_school_percentage =
            res.data.data.schools_count_percentage;
          this.total_learners = res.data.total_learners;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAnalytics(filters = null, url = false) {
      filters = this.filters ?? filters;
      this.loading = true;
      let uri = url ? url : route("lin_manager.admin.analytics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.analytics = res.data.analytics;
          this.anal_student_ap = res.data.data.filter(
            (a) => a.is_verified == "true"
          );
          this.anal_student_rej = res.data.data.filter(
            (a) => a.is_verified == "false" && a.status == "rejected"
          );
          this.anal_student_pend = res.data.data.filter(
            (a) => a.is_verified == "false" && a.status == "pending"
          );
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getAllSessions();
    this.getAnalytics();
    this.getLgas();
    this.getSchools();
    this.filters.session_id = this.$page.props.active_session.session.id;
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scope>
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
