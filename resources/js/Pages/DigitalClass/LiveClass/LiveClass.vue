<template>
  <div>
    <div class="main-card mb-4 card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header">
        <i class="header-icon pe-7s-video icon-gradient bg-plum-plate"></i>Live
        Class
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <button
            type="submit"
            class="btn btn-alternate mr-3"
            @click="$bvModal.show('create-class')"
          >
            <i class="pe-7s-video"></i> Schedule Live Class
          </button>
          <button
            type="submit"
            class="btn btn-focus"
            @click="$bvModal.show('edit-link')"
          >
            <i class="pe-7s-edit"></i> Change Meeting Link
          </button>
        </div>
      </div>
      <div class="card-body">
        <div
          class="row mb-4"
          style="border-bottom: 1px solid #dddddd !important"
        >
          <div class="col-md-3">
            <div class="card mb-3 widget-content" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Total</div>
                  <div class="widget-subheading">Live Classes</div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span>{{ClassCount}}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card mb-3 widget-content" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Total</div>
                  <div class="widget-subheading">Student Participation</div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span>{{ClassRating.totalJoined}}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card mb-3 widget-content" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Total</div>
                  <div class="widget-subheading">Student Ratings</div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span>{{ClassRating.totalRate}}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card mb-3 widget-content">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Average Rating</div>
                  <rate :length="5" :value="ClassRating.averageRate"  :readonly="true" />
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span>{{AverageRating}}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text" v-if="getClassesLoading">
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Class</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.classSchId"
                  @change="
                    fetchSubjects(filter.classSchId);
                    setClassName(filter.classSchId);
                  "
                >
                  <option value="">-- Select Class --</option>
                  <option
                    v-for="cl_sch in classSchools"
                    :key="cl_sch.Id"
                    :value="cl_sch.id"
                  >
                    {{ cl_sch.name }}{{ cl_sch.armname }} -
                    {{ cl_sch.prog_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text" v-if="getSubjectLoading"
                    ><i class="fa fa-spinner fa-pulse fa-1x"></i
                  ></span>
                  <span class="input-group-text" v-else> Subject</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.subjectId"
                >
                  <option value="">-- Select Subject --</option>
                  <option
                    v-for="subj in subjects"
                    :key="subj.id"
                    :value="subj.id"
                  >
                    {{ subj.subject_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-2 mb-2 d-flex align-items-center">
              <button @click="getLiveClass" class="btn btn-sm btn-alternate">
                FETCH
              </button>
            </div>
          </div>
          <div
            class="alert alert-warning text-center"
            v-if="filter.classSchId == '' || filter.subjectId == ''"
          >
            <i class="fas fa-info-circle"></i>
            <b>Select all filters to fetch Live Class</b>
          </div>
          <div v-else>
            <div class="scroll-area-lg" v-if="liveClasses.length">
              <div class="row">
                <div class="col-md-12">
                  <table
                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                  >
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Topic</th>
                        <th width="10%">Date</th>
                        <th width="10%">Start Time</th>
                        <th width="10%">Status</th>
                        <th>Rated</th>
                        <th width="14%">Rating</th>
                        <th>Joined</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(live, index) in liveClasses" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>{{ live.subject_name }}</td>
                        <td>{{ live.topic }}</td>
                        <td>{{ live.date }}</td>
                        <td>{{ live.time }}</td>
                        <td>
                          <div
                            class="ml-1 badge badge-pill badge-success badge-success"
                            :class="{
                              'badge-success': live.status == '1',
                              'badge-danger': live.status == '3',
                              'badge-info': live.status == '2',
                            }"
                          >
                            <span v-if="live.status == '1'"> ONGOING</span>
                            <span v-if="live.status == '2'"> SCHEDULED</span>
                            <span v-if="live.status == '3'"> ELASPED</span>
                          </div>
                        </td>
                        <td>{{ live.totalRate }}</td>
                        <td>
                          <rate
                            :length="5"
                            :value="live.rate"
                            :readonly="true"
                            class="ratingstyle"
                          />
                        </td>
                        <td
                          @click="
                            setCurrent(live);
                            $bvModal.show('view-joined');
                          "
                          style="cursor: pointer"
                        >
                          {{ live.joined }}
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
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="OpenUrl"
                                v-if="live.status == '1'"
                              >
                                <i
                                  class="pe-7s-video icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Start Class</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrent(live);
                                  $bvModal.show('edit-class');
                                "
                              >
                                <i
                                  class="pe-7s-switch icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Edit Class</span>
                              </button>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                  <!-- <div v-if="liveClasses.data != '' " class="card-footer">
                    <pagination :links="liveClasses.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                  </div> -->
                </div>
              </div>
            </div>
            <div class="alert alert-info text-center" v-else>
              <b>No Live Class Set</b>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- edit meeting link modal  -->
    <b-modal id="edit-link" hide-footer>
      <template v-slot:modal-title>
        Edit meeting link
      </template>
      <meetingLink :my_modal="this.$bvModal" @link-Created="getLiveClass" />
    </b-modal>

    <!-- schedule live class modal  -->
    <b-modal id="create-class" hide-footer>
      <template v-slot:modal-title>
        Schedule Live Class
      </template>
      <createLiveClass
        :my_modal="this.$bvModal"
        @class-Created="showScheduled"
      />
    </b-modal>

    <!-- edit live class modal  -->
    <b-modal id="edit-class" hide-footer>
      <template v-slot:modal-title>
        Edit Live Class
      </template>
      <editLiveClass
        :my_modal="this.$bvModal"
        :live="current_live"
        @live-Edited="showScheduled"
      />
    </b-modal>

    <!-- view students who joined a live class modal  -->
    <b-modal id="view-joined" hide-footer>
      <template v-slot:modal-title>
        Student who joined this Live Class
      </template>
      <viewjoin :my_modal="this.$bvModal" :live="current_live.student" />
    </b-modal>
  </div>
</template>

<script>
import Vue from "vue";
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";
import createLiveClass from "./CreateLiveClass";
import editLiveClass from "./EditLiveClass";
import meetingLink from "./EditMeetingLink";
import viewjoin from "./ViewJoinDetails";
import rate from 'vue-rate'
import "vue-rate/dist/vue-rate.css";
import { Inertia } from "@inertiajs/inertia";
// Vue.use(rate);
// import Pagination from "@/AppLayouts/Components/Pagination.vue";

export default {
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    createLiveClass,
    editLiveClass,
    meetingLink,
    // Pagination,
    viewjoin,
  },

  data() {
    return {
      loading: false,
      disable: true,
      current_live: {},
      ClassCount: "",
      class_id: "",
      subj_id: "",
      class_subject: {},
      liveClasses: {},
      ClassRating: 0,
      AverageRating: 0,
      getSubjectLoading: false,
      getClassesLoading: false,
      filter: {
        classSchId: "",
        subjectId: "",
        selectedSesTerm: "",
        schoolId: "",
      },
      classSchools: {},
      subjects: {},
    };
  },
  methods: {
    //set current live class
    setCurrent(live) {
      this.current_live = live;
    },
    OpenUrl() {
      window.open(
        this.$page.props.auth.user.meeting_url,
        "popup",
        "width=600,height=600"
      );
      return false;
    },
    getClasses() {
      this.getClassesLoading = true;
      axios
        .get(
          "/digital_class/lesson_note/classes/" +
            this.$page.props.auth.school.id
        )
        .then((res) => {
          this.classSchools = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },
    setClassName(class_school_id) {},
    fetchSubjects(class_school_id) {
      this.getSubjectLoading = true;
      axios
        .post("/digital_class/lesson_note/subjects", {
          class_school_id,
          school_id: this.$page.props.auth.school.id,
        })
        .then((res) => {
          this.subjects = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getSubjectLoading = false;
        });
    },

    // get all live classes
    getLiveClass(filters = null, url = false) {
      if (this.filter.classSchId !== "" && this.filter.subjectId !== "") {
        // this.updateStatus();
        this.getClassCount();
        this.getClassRating();
        this.loading = true;
        axios({
          method: "post",
          url: this.route("digital_class.live_class.fetch"),
          data: this.filter,
        })
          .then((res) => {
            this.liveClasses = res.data;
            this.Tot_Classes = this.liveClasses.length;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },

    // get live class count
    getClassCount(filters = null, url = false) {
      if (this.filter.classSchId !== "" && this.filter.subjectId !== "") {
        this.loading = true;
        axios({
          method: "post",
          url: this.route("digital_class.live_class.classes_count"),
          data: this.filter,
        })
          .then((res) => {
            this.ClassCount = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },
    syncSettings() {
      this.loading = true;
      axios
        .post(this.$route("liveclass.sync.settings"))
        .then((res) => {
          this.loading = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    // get live class ratings
    getClassRating(filters = null, url = false) {
      if (this.filter.classSchId !== "" && this.filter.subjectId !== "") {
        this.loading = true;
        axios({
          method: "post",
          url: this.route("digital_class.live_class.get_rating"),
          data: this.filter,
        })
          .then((res) => {
            this.ClassRating = res.data;
            this.AverageRating = Math.round(res.data.averageRate);
          })
          .catch((err) => {
            // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },

    async showScheduled(data) {
      this.filter.classSchId = data.class_id ? data.class_id : data.class_school_id
      await this.fetchSubjects(this.filter.classSchId)
      this.filter.subjectId = data.subject_id
      await this.getLiveClass()
    },
    //get next page
    getNextPage(k) {
      this.getLiveClass(this.filter, k);
    },
  },
  mounted() {
    // this.syncSettings();
    this.getClasses();
    this.filter.selectedSesTerm = this.$page.props.active_session.id;
    this.filter.schoolId = this.$page.props.auth.school.id;
  },
};
</script>

<style >
.ratingstyle .Rate__star {
  padding: 0 !important;
}
</style>