<template>
  <div>
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Session</span>
            </div>
            <select
              @change="getPaginatedStudents(filters)"
              class="form-control custom-select"
              v-model="filters.ses_id"
            >
              <option value="">-- Select --</option>
              <option
                v-for="ses_term in session"
                :key="ses_term.id"
                :value="ses_term.id"
              >
                {{ ses_term.session_name }}
              </option>
            </select>
          </div>
        </div>

        <!-- <div class="col-md-3 mb-2">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">School category</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="filters.school_category"
                @change="getPaginatedStudents(filters);"
            >
                <option value="">--Choose--</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
            </select>
            </div>
        </div> -->
        <div class="col-md-2 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Status</span>
            </div>
            <select class="form-control custom-select" v-model="filters.status">
              <option value="">--Choose--</option>
              <option value="placed">Placed</option>
              <option value="unplaced">Unplaced</option>
            </select>
          </div>
        </div>
        <div class="col-md-3 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Search</span>
            </div>
            <input type="text" v-model="filters.search" class="form-control" />
          </div>
        </div>
        <div class="col-md-1 mb-2">
          <button
            @click="getPaginatedStudents(filters)"
            type="button"
            class="btn btn-success"
          >
            Search
          </button>
        </div>

        <div class="col-md-3 mb-2">
          <div class="text-right" v-if="school_info.cutoff">
            <h5>
              School Cutoff :
              <span class="badge badge-pills badge-primary p-2 cutoff">{{
                school_info.cutoff
              }}</span>
            </h5>
          </div>
        </div>
      </div>
      <div class="">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="table-responsive-sm" v-if="all_students">
          <table
            class="table table-bordered table-sm table-striped table-hover"
          >
            <thead>
              <tr>
                <th width="2%">#</th>
                <th width="40%">Student Information</th>
                <th width="8%" style="text-align: center">Score</th>
                <th width="40%">Placement From</th>
                <th width="5%">Class</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(stu, index) in all_students.data" :key="index">
                <td>{{ index + 1 }}</td>
                <td>
                  <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left mr-3">
                        <img
                          width="42"
                          height="50"
                          :src="stu.image"
                          alt=""
                          class="rounded"
                        />
                      </div>
                      <div class="widget-content-left">
                        <div class="widget-heading">
                          {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                        </div>
                        <div class="widget-subheading">
                          {{ stu.sex }} {{ stu.religion }}
                        </div>
                      </div>
                      <div class="widget-content-right" v-if="stu.userid">
                        <div class="badge badge-danger">{{ stu.userid }}</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td>{{ stu.ce_score }}</td>
                <td>
                  <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left mr-3">
                        <img
                          width="42"
                          height="50"
                          :src="
                            stu.pry_school_logo
                              ? stu.pry_school_logo
                              : 'https://edutams.tasued.edu.ng/images/tams.jpeg'
                          "
                          alt=""
                          class="rounded"
                        />
                      </div>
                      <div class="widget-content-left">
                        <div class="widget-heading">
                          {{ stu.pry_school_name }}
                        </div>
                        <!-- <div class="widget-subheading">
                            {{ stu.primary_school.lga.lganame + " LGA" }}
                        </div> -->
                        <div class="widget-subheading">
                          {{ stu.type }}
                        </div>
                      </div>
                      <div class="widget-content-right">
                        <div class="badge badge-danger">
                          {{ stu.pry_school_code }}
                        </div>
                      </div>
                    </div>
                  </div>
                </td>
                <td>
                  <div v-if="stu.class_desc_name">
                    {{ stu.name }}
                    {{ stu.class_desc_name }}
                  </div>
                </td>
                <td>
                  <div class="badge badge-success" v-if="stu.class_desc_name">
                    Placed
                  </div>
                  <div class="btn-actions-pane-right actions-icon-btn">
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
                          @click="
                            current = stu;
                            $bvModal.show('add-placemet-to-class');
                          "
                          v-if="!stu.class_desc_name"
                        >
                          <i class="dropdown-icon lnr-inbox"></i>
                          <span>Add to Class</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            current = stu;
                            $bvModal.show('add-placemet-to-class');
                          "
                          v-if="stu.class_desc_name"
                        >
                          <i class="dropdown-icon lnr-inbox"></i>
                          <span>Re-Add to Class</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="alert alert-info shadow-sm" v-else>
          <h4>No records found</h4>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <pagination
        :links="all_students.links"
        v-on:fetchDataFrom="getNextPage($event)"
      ></pagination>
    </div>
    <!-- Modals -->
    <b-modal
      size="lg"
      id="add-placemet-to-class"
      title="Add Student to Class"
      hide-footer
    >
      <Create
        :my_modal="$bvModal"
        @created="getPaginatedStudents(filters, currentLink)"
        :current="current"
        :lgas="lgas"
      />
    </b-modal>
    <!--  -->

    <vue-easy-print tableShow ref="easyPrint" style="display: none">
      <h4 class="text-uppercase text-center">
        {{ $page.props.auth.school.school_name }} Placement List
      </h4>
      <table class="table table-bordered table-sm table-striped table-hover">
        <thead>
          <tr>
            <th width="2%">#</th>
            <th width="38%">Student Information</th>
            <th width="28%">Placement From</th>
            <th width="5%">Class</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(stu, index) in all_students.data" :key="index">
            <td>{{ index + 1 }}</td>
            <td>
              <div class="widget-content p-0">
                <div class="widget-content-wrapper">
                  <div class="widget-content-left mr-3">
                    <img
                      width="42"
                      height="50"
                      :src="stu.image"
                      alt=""
                      class="rounded"
                    />
                  </div>
                  <div class="widget-content-left">
                    <div class="widget-heading">
                      {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                    </div>
                    <div class="widget-subheading">
                      {{ stu.sex }} {{ stu.religion }}
                    </div>
                  </div>
                  <div class="widget-content-right" v-if="stu.userid">
                    <div class="badge badge-danger">{{ stu.userid }}</div>
                  </div>
                </div>
              </div>
            </td>

            <td>
              <div class="widget-content p-0" v-if="stu.pry_school_logo">
                <div class="widget-content-wrapper">
                  <div class="widget-content-left mr-3">
                    <img
                      width="42"
                      height="50"
                      :src="stu.pry_school_logo"
                      alt=""
                      class="rounded"
                    />
                  </div>
                  <div class="widget-content-left">
                    <div class="widget-heading">{{ stu.pry_school_name }}</div>
                    <!-- <div class="widget-subheading">
                            {{ stu.primary_school.lga.lganame + " LGA" }}
                        </div> -->
                    <div class="widget-subheading">
                      {{ stu.type }}
                    </div>
                  </div>
                  <div class="widget-content-right">
                    <div class="badge badge-danger">
                      {{ stu.pry_school_code }}
                    </div>
                  </div>
                </div>
              </div>
              <div class="alert alert-danger" v-else>
                <p>No placement found</p>
              </div>
            </td>
            <td>
              <div v-if="stu.class_school">
                {{ stu.name }}
                {{ stu.class_desc_name }}
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </vue-easy-print>

    <!--  -->
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";
import Create from "./Partials/Create";
import vueEasyPrint from "vue-easy-print";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

export default {
  props: ["session", "admission_session_record"],
  components: {
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Create,
    vueEasyPrint,
  },
  data() {
    return {
      all_students: { data: [] },
      current: {},
      filters: {},
      lgas: {},
      analyticsLoading: false,
      loading: false,
      session_term: [],
      school_info: [],
      currentLink: "",
      lgas: [],
      currentLink: "",
      analytics: "",
    };
  },
  methods: {
    getPaginatedStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.client.paginated_placed");
      axios
        .post(uri, { filters: filters, unplaced: true })
        .then((res) => {
          this.loading = false;
          this.all_students = res.data;
          // this.analytics = res.data.analytics
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.currentLink = k;
      this.getPaginatedStudents(this.filters, k);
    },
    getAdmissionSchoolCutOff(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.client.getSchoolCutoff");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.loading = false;
          this.school_info = res.data;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.client.placed_analytics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.loading = false;
          eventBus.$emit("placement_analytics_data", res.data);
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  created() {
    let $this = this;
    eventBus.$on("printStdInfo", () => {
      $this.$refs.easyPrint.print();
    });
  },
  mounted() {
    this.filters.ses_id = this.admission_session_record.session_id;
    this.getPaginatedStudents(this.filters);
    this.getAdmissionSchoolCutOff(this.filters);
    this.getAnalytics(this.filters);
    console.log(this.filters);
  },
};
</script>

<style scoped>
.cutoff {
  font-size: 14px;
  border-radius: 50%;
}
</style>
