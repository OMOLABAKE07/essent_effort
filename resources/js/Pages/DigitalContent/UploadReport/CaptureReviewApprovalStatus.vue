<template>
  <div>
    <VueElementLoading
      :active="analytics_loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header">
            <i class="header-icon pe-7s-id icon-gradient bg-plum-plate"></i>
            Overview Activities &nbsp;
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
              <div class="widget-content p-0 w-100">
                <div class="widget-content-outer">
                  <div class="widget-content-left">
                    <div class="text-dark text-center fsize-1">
                      <b>Uploaded Contents</b>
                    </div>
                  </div>
                  <span class="text-dark mb-3 text-center">Total number of content uploaded:
                    {{ uploadAnalytics.total_uploaded }}
                  </span>
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left pr-2 fsize-1">
                      <div class="widget-numbers mt-0 fsize-1 text-alternate">
                        {{calculatePacentage(uploadAnalytics.total_uploaded, uploadAnalytics.total_content)+'%'}}
                      </div>
                    </div>
                    <div class="widget-content-right w-100">
                      <div class="progress-bar-xs progress">
                        <div
                          class="progress-bar bg-alternate"
                          role="progressbar"
                          aria-valuemin="0"
                          aria-valuemax="100"
                          :aria-valuenow="calculatePacentage(uploadAnalytics.total_uploaded, uploadAnalytics.total_content)+'%'"
                          :style="'width:'+calculatePacentage(uploadAnalytics.total_uploaded, uploadAnalytics.total_content)+'%'"
                        ></div>
                      </div>
                    </div>
                  </div>
                  <div class="widget-content-left fsize-1">
                    <div class="text-dark text-center">
                      <b>{{ uploadAnalytics.total_content }}  Total Contents</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
              <div class="widget-content p-0 w-100">
                <div class="widget-content-outer">
                  <div class="widget-content-left">
                    <div class="text-dark text-center fsize-1">
                      <b>Coordinator Review</b>
                    </div>
                  </div>
                  <span class="text-dark mb-3 text-center">
                    Total number of approved contents:
                    {{ uploadAnalytics.total_cordinator_approval }}
                  </span>
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left pr-2 fsize-1">
                      <div class="widget-numbers mt-0 fsize-1 text-info">
                        {{calculatePacentage(uploadAnalytics.total_cordinator_approval, uploadAnalytics.total_uploaded)+'%'}}
                      </div>
                    </div>
                    <div class="widget-content-right w-100">
                      <div class="progress-bar-xs progress">
                        <div
                          class="progress-bar bg-info"
                          role="progressbar"
                          aria-valuemin="0"
                          aria-valuemax="100"
                          :aria-valuenow="calculatePacentage(uploadAnalytics.total_cordinator_approval, uploadAnalytics.total_uploaded)+'%'"
                          :style="'width:' + calculatePacentage(uploadAnalytics.total_cordinator_approval, uploadAnalytics.total_uploaded)+'%'"
                        ></div>
                      </div>
                    </div>
                  </div>
                  <div class="widget-content-left fsize-1">
                    <div class="text-dark text-center">
                      <b>{{ uploadAnalytics.total_uploaded }} Uploaded Contents</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
              <div class="widget-content p-0 w-100">
                <div class="widget-content-outer">
                  <div class="widget-content-left">
                    <div class="text-dark text-center fsize-1">
                      <b>Reviewer Review</b>
                    </div>
                  </div>
                  <span class="text-dark mb-3 text-center">
                    Total number of approved contents:
                    {{ uploadAnalytics.total_reviewer_approval }}
                  </span>
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left pr-2 fsize-1">
                      <div class="widget-numbers mt-0 fsize-1 text-success">
                        {{calculatePacentage(uploadAnalytics.total_reviewer_approval, uploadAnalytics.total_uploaded)+'%'}}
                      </div>
                    </div>
                    <div class="widget-content-right w-100">
                      <div class="progress-bar-xs progress">
                        <div
                          class="progress-bar bg-success"
                          role="progressbar"
                          aria-valuemin="0"
                          aria-valuemax="100"
                          :aria-valuenow="calculatePacentage(uploadAnalytics.total_reviewer_approval, uploadAnalytics.total_uploaded)+'%'"
                          :style="'width:' + calculatePacentage(uploadAnalytics.total_reviewer_approval, uploadAnalytics.total_uploaded)+'%'"
                        ></div>
                      </div>
                    </div>
                  </div>
                  <div class="widget-content-left fsize-1">
                    <div class="text-dark text-center">
                      <b>{{ uploadAnalytics.total_uploaded }} Uploaded Contents</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-body">
            <div class="row my-3">
              <div class="col-md-3 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Term</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.termId">
                    <option value="">--Select Term--</option>
                    <option v-for="term in terms"
                      :key="term.id"
                      :value="term.id"
                    > {{ term.term_name }}</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Division</span>
                  </div>
                  <select class="form-control custom-select"
                    v-model="filter.divisionId"
                    @change="getClasses(filter.divisionId)"
                  >
                    <option value="">--select Division--</option>
                    <option v-for="div in divisions" :key="div.id" :value="div.id">
                        {{ div.name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-2 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" v-if="getClassesLoading == true">
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <span v-else class="input-group-text">Class</span>
                  </div>
                  <select class="form-control custom-select"
                    v-model="filter.classId"
                    @change="getSubjects"
                  >
                    <option value="">--Select Class--</option>
                    <option v-for="cls in division_classes" :key="cls.id" :value="cls.id">
                      {{ cls.name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" v-if="getSubjectLoading == true">
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <span v-else class="input-group-text">Subject</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.subjectId">
                    <option value="">--Select Subject--</option>
                    <option
                      v-for="subject in division_subjects" :key="subject.id"
                      :value="subject.id"
                    >{{ subject.subject_name }}</option>
                  </select>
                </div>
              </div>
              <div class="col-md-1 mb-3 d-flex align-items-center">
                <button
                  class="btn btn-sm btn-alternate btn-block"
                  @click="fetchUploads();
                          fetchUploadAnalytics();
                          fetchMappings()"
                >
                  FETCH
                </button>
              </div>
            </div>
            <br />
            <div
              class="alert alert-warning text-center"
              v-if="
                !filter.termId ||
                !filter.divisionId ||
                !filter.subjectId ||
                !filter.classId
              "
            >
              <i class="fas fa-info-circle"></i>
              <b>Select all filters to fetch scheme of work</b>
            </div>
            <div
              v-else
              class="scroll-area-lg"
              style="overflow-x: scroll !important; height: 1000px"
            >
              <VueElementLoading
                :active="upload_loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="row">
                <div class="col-md-4 mb-2">
                  <p class="font-weight-bolder">Content Creator:&nbsp;
                    <i class="text-info">{{ mappings.contentCreator?.user?.lname }} {{ mappings.contentCreator?.user?.fname }}</i>
                  </p>
                </div>
                <div class="col-md-4 mb-2">
                  <p class="font-weight-bolder">Coordinator:&nbsp;
                    <i class="text-info">{{ mappings.coordinator?.user?.lname }} {{ mappings.coordinator?.user?.fname }}</i>
                  </p>
                </div>
                <div class="col-md-4 mb-2">
                  <p class="font-weight-bolder">Reviewer:&nbsp;
                    <i class="text-info">{{ mappings.reviewer?.user?.lname }} {{ mappings.reviewer?.user?.fname }}</i>
                  </p>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table table-sm table-striped table-hover">
                  <thead>
                    <tr>
                      <th width="10%">Weeks</th>
                      <th width="15%">Topics</th>
                      <th width="15%">Sub Topic</th>
                      <th width="15%">Teacher Upload</th>
                      <th width="15%">Coordinator Review</th>
                      <th width="15%">Reviewer Approval</th>
                      <th width="15%">Download Content</th>
                    </tr>
                  </thead>
                  <tbody>
                    <template v-for="(content, i) in uploadedContents">
                      <tr
                        v-if="
                          i == 0 ||
                          content.week_name !== uploadedContents[i - 1].week_name ||
                          content.topic_reference_id !==
                          uploadedContents[i - 1].topic_reference_id
                        "
                        :key="i"
                      >
                        <td
                          v-if="
                            i == 0 ||
                            content.week_name !== uploadedContents[i - 1].week_name
                          "
                        >
                          {{ content.week_name }}
                        </td>
                        <td v-else></td>
                        <td>
                          <div class="d-flex" v-if="content.topic != null">
                            <span>
                              {{ content.topic }}
                            </span>
                          </div>
                        </td>
                        <td>
                          {{ content.subtopic }}
                        </td>
                        <td>
                            <div v-if="$page.props.auth.user.user_type.id == 1">
                            <button
                              type="button"
                              class="btn btn-sm btn-alternate"
                              v-if="(content.topic == null) || (content.topic == null && content.subtopic == null && content.content !== null)"
                            >
                              <i
                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                              ></i>
                              <span @click="uploadScheme(content)">Map Scheme</span>
                            </button>
                          </div>
                          <div class="widget-content p-0">
                            <span :class="`badge ${content.content ? 'badge-secondary' : 'badge-info'}`">
                                {{ content.content ? 'Content Uploaded' : 'No Content' }}
                            </span>
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              v-if="mappings.contentCreator?.user_id == $page.props.auth.user.id"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="!content.content">
                                <button @click="setCurrent(content); $bvModal.show('add-content')"
                                  type="button" class="dropdown-item"
                                >
                                  <span>Upload</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button"
                                  class="dropdown-item"
                                  @click="setCurrent(content, 'content_creator'); $bvModal.show('view-content')"
                                >
                                  <span>View</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button" @click="setCurrent(content); $bvModal.show('add-content')"
                                  class="dropdown-item"
                                >
                                  <span>Re-Upload</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                        <td>
                          <div class="widget-content p-0">
                            <span :class="`badge ${content.coordinator_review_status == 'pending' ?
                                'badge-warning' : content.coordinator_review_status == 'approved' ?
                                'badge-success' : !content.coordinator_review_status ?
                                'badge-info' : 'badge-danger'}`">
                                {{ content.coordinator_review_status ? content.coordinator_review_status : 'No Content' }}
                            </span>
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              v-if="content.content && mappings.coordinator?.user_id == $page.props.auth.user.id"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="content.content">
                                <button type="button"
                                  class="dropdown-item"
                                  @click="setCurrent(content, 'coordinator'); $bvModal.show('view-content')"
                                >
                                  <span>Review</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button" @click="setCurrent(content); $bvModal.show('add-content')"
                                  class="dropdown-item"
                                >
                                  <span>Re-Upload</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                        <td>
                          <div class="widget-content p-0">
                            <span :class="`badge ${content.reviewer_review_status == 'pending' ?
                                'badge-warning' : content.reviewer_review_status == 'approved' ?
                                'badge-success' : !content.reviewer_review_status ?
                                'badge-info' : 'badge-danger'}`">
                                {{ content.reviewer_review_status ? content.reviewer_review_status : 'No Content' }}
                            </span>
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              v-if="content.content && content.coordinator_review_status == 'approved'
                                    && mappings.reviewer?.user_id == $page.props.auth.user.id"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="content.content">
                                <button type="button"
                                  class="dropdown-item"
                                  @click="setCurrent(content, 'reviewer'); $bvModal.show('view-content')"
                                >
                                  <span>Review</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button" @click="setCurrent(content); $bvModal.show('add-content')"
                                  class="dropdown-item"
                                >
                                  <span>Re-Upload</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                        <td v-if="$page.props.auth.user.user_type.id == 1">
                          <a  class="btn btn-sm btn-alternate btn-block" :href="content.content" download>Download content</a>
                        </td>
                      </tr>

                      <tr v-else :key="'week' + i">
                        <td></td>
                        <td></td>
                        <td>{{ content.subtopic }}</td>
                        
                        <td>
                            <div v-if="$page.props.auth.user.user_type.id == 1">
                                <button
                                  type="button"
                                  class="btn btn-sm btn-alternate"
                                  v-if="(content.topic == null) || (content.topic == null && content.subtopic == null && content.content !== null)"
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span @click="uploadScheme(content)">Map Scheme</span>
                                </button>
                            </div>
                          <div class="widget-content p-0">
                            <span :class="`badge ${content.content ? 'badge-secondary' : 'badge-info'}`">
                                {{ content.content ? 'Content Uploaded' : 'No Content' }}
                            </span>
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              v-if="mappings.contentCreator?.user_id == $page.props.auth.user.id"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="!content.content">
                                <button @click="setCurrent(content); $bvModal.show('add-content')"
                                  type="button" class="dropdown-item"
                                >
                                  <span>Upload</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button"
                                  class="dropdown-item"
                                  @click="setCurrent(content, 'content_creator'); $bvModal.show('view-content')"
                                >
                                  <span>View</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button" @click="setCurrent(content); $bvModal.show('add-content')"
                                  class="dropdown-item"
                                >
                                  <span>Re-Upload</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                        <td>
                          <div class="widget-content p-0">
                            <span :class="`badge ${content.coordinator_review_status == 'pending' ?
                                'badge-warning' : content.coordinator_review_status == 'approved' ?
                                'badge-success' : !content.coordinator_review_status ?
                                'badge-info': 'badge-danger'}`">
                                {{ content.coordinator_review_status ? content.coordinator_review_status : 'No Content' }}
                            </span>
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              v-if="content.content && mappings.coordinator?.user_id == $page.props.auth.user.id"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="content.content">
                                <button type="button"
                                  class="dropdown-item"
                                  @click="setCurrent(content, 'coordinator'); $bvModal.show('view-content')"
                                >
                                  <span>Review</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button" @click="setCurrent(content); $bvModal.show('add-content')"
                                  class="dropdown-item"
                                >
                                  <span>Re-Upload</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                        <td>
                          <div class="widget-content p-0">
                            <!-- <button
                              type="button"
                              tabindex="0"
                              v-if="(content.topic == null) || (content.topic == null && content.subtopic == null && content.content != null)"
                            >
                              <i
                                class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                              ></i>
                              <span @click="uploadScheme(content)">Map Scheme</span>
                            </button> -->
                            <span :class="`badge ${content.reviewer_review_status == 'pending' ?
                                'badge-warning' : content.reviewer_review_status == 'approved' ?
                                'badge-success' : !content.reviewer_review_status ?
                                'badge-info' : 'badge-danger'}`">
                                {{ content.reviewer_review_status ? content.reviewer_review_status : 'No Content' }}
                            </span>
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              v-if="content.content && content.coordinator_review_status == 'approved' &&
                                    mappings.reviewer?.user_id == $page.props.auth.user.id"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="content.content">
                                <button type="button"
                                  class="dropdown-item"
                                  @click="setCurrent(content, 'reviewer'); $bvModal.show('view-content')"
                                >
                                  <span>Review</span>
                                </button>
                              </div>
                              <div v-if="content.content">
                                <button type="button" @click="setCurrent(content); $bvModal.show('add-content')"
                                  class="dropdown-item"
                                >
                                  <span>Re-Upload</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                        <td v-if="$page.props.auth.user.user_type.id == 1">
                          <a  class="btn btn-sm btn-alternate btn-block" :href="content.content" download>Download content</a>
                        </td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <b-modal id="add-content" hide-footer>
      <template v-slot:modal-title> Add Content </template>

      <addContent
        :my_modal="this.$bvModal"
        :currentContent="currentContent"
        :filter="filter"
        @contentAdded="fetchUploads"
      />
    </b-modal>

    <b-modal id="view-content" size="lg" hide-footer no-close-on-backdrop no-close-on-esc>
      <template v-slot:modal-title> View Content </template>
      <viewContent
        :my_modal="this.$bvModal"
        :doc="currentContent"
        :userType="userType"
        @contentReviewed="fetchUploads"
      />
    </b-modal>
    <b-modal id="set-scheme" size="xl" hide-footer>
      <template v-slot:modal-title>
        Set scheme for
      </template>
      <SetSchemeForContent
        :scheme="current_scheme"
        :my_modal="this.$bvModal"
        @scheme-set="fetchUploads"
        :filter="filter"
      />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import addContent from './AddContent.vue'
import viewContent from './ViewContent.vue'
import SetSchemeForContent from './SetSchemeForContent.vue'
import toastr from "toastr";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
  components: {
    VueElementLoading,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VuePerfectScrollbar,
    Spinner,
    addContent,
    viewContent,
    SetSchemeForContent
  },
  data: () => ({
    analytics_loading: false,
    upload_loading: false,
    getClassesLoading: false,
    getSubjectLoading: false,
    loading: false,
    terms: [],
    divisions: [],
    division_classes: [],
    uploadedContents: [],
    currentContent: {},
    userType: null,
    uploadAnalytics: [],
    mappings: [],
    filter: {
      termId: "",
      divisionId: '',
      classId: '',
      subjectId: ''
    },
    current_scheme:{}
  }),
  methods: {
    setCurrent(data, type) {
      if(data) {
        this.userType = type
      }
      this.currentContent = data
    },
    // Get all Term
    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_term"))
        .then((res) => {
          this.terms = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getDivisions() {
      let url = this.route("digital_content.content_creator.get_divisions_mapping");
      axios.get(url).then((res) => {
        this.divisions = res.data.data;
      });
    },
    getClasses() {
      this.filter.classId = "";
      this.getClassesLoading = true;

      axios
        .get("/api/division/" + this.filter.divisionId)
        .then((res) => {
          this.division_classes = res.data.data;
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },
    getSubjects() {
      this.filter.subjectId = "";
      this.getSubjectLoading = true;

      axios
        .get("/api/subjects/" + this.filter.divisionId)
        .then((res) => {
          this.division_subjects = res.data.data;
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.getSubjectLoading = false;
        });
    },
    fetchUploads() {
      this.upload_loading = true
      axios.post(this.route('digital_content.upload_report.upload_scheme'), this.filter)
            .then(res => {
              this.uploadedContents = res.data
            })
            .catch(err => {
              // swal("Error", err.response.message, "Error");
            })
            .finally(() => this.upload_loading = false)
    },
    fetchMappings() {
      this.upload_loading = true
      axios.post(this.route('digital_content.upload_report.mappings'), this.filter)
            .then(res => {
              this.mappings = res.data
            })
            .catch(err => {
              // swal("Error", err.response.message, "Error");
            })
            .finally(() => this.upload_loading = false)
    },
    fetchUploadAnalytics() {
      this.analytics_loading = true
      axios.post(this.route('digital_content.upload_report.analytics'), this.filter)
            .then(res => {
              this.uploadAnalytics = res.data[0]
            })
            .catch(err => {
              // swal("Error", err.response.message, "Error");
            })
            .finally(() => this.analytics_loading = false)
    },
    calculatePacentage(param, total){
        try {
           var tot = Math.floor(Math.round((100*Number(param)) / Number(total)))
            return tot ?? 0
        } catch (error) {
          // console.log(error);
        }

    },
    uploadScheme(scheme){
      this.$bvModal.show("set-scheme");
      this.current_scheme =scheme;
    }
  },
  mounted() {
    this.getAllTerm()
    this.getDivisions()
  },
};
</script>

  <style scoped>
.widget-chart {
  text-align: center;
  padding: 2rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
  position: absolute;
  top: 10px;
  left: 5px;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
  margin-left: 10px !important;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
</style>
