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
                class="
                  card-header-title
                  font-size-lg
                  text-capitalize
                  font-weight-normal
                "
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Bece Placement Registration for Primary Schools
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session</span>
                    </div>
                    <select
                      @change="getPaginatedStudents"
                      class="form-control custom-select"
                      v-model="filters.session_id"
                    >
                      <option value="">--select--</option>
                      <option
                        v-for="item in session"
                        :key="item.id"
                        :value="item.id"
                      >
                        {{ item.session_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                    />
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <button
                    @click="getPaginatedStudents(filters)"
                    type="button"
                    class="btn btn-success"
                  >
                    Search
                  </button>
                </div>
              </div>
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div
                  class="table-responsive-sm"
                  v-if="all_students.data.length"
                >
                  <table
                    class="
                      table table-bordered table-sm table-striped table-hover
                    "
                  >
                    <thead>
                      <tr>
                        <th width="2%">#</th>
                        <th width="38%">Student Information</th>
                        <th width="28%">Placement From</th>
                        <th width="5%">Class</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(stu, index) in all_students.data"
                        :key="index"
                      >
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
                                  {{
                                    stu.lname +
                                    " " +
                                    stu.fname +
                                    " " +
                                    stu.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ stu.sex }} {{ stu.religion }} <br />
                                  {{ stu.applicant_number }}
                                </div>
                              </div>
                              <div
                                class="widget-content-right"
                                v-if="stu.userid"
                              >
                                <div class="badge badge-danger">
                                  {{ stu.userid }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>

                        <td>
                          <div
                            class="widget-content p-0"
                            v-if="stu.prev_school_name"
                          >
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="stu.prev_school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ stu.prev_school_name }}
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
                                  {{ stu.prev_school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="alert alert-danger" v-else>
                            <p>No placement found</p>
                          </div>
                        </td>
                        <td>
                          <div v-if="stu.class_desc_name">
                            {{ stu.name }}
                            {{ stu.class_desc_name }}
                            {{ stu.dept_name }}
                          </div>
                        </td>
                        <td>
                          <div class="btn-actions-pane-right actions-icon-btn">
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="!stu.class_desc_name">
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    current = stu;
                                    $bvModal.show('add-placemet-to-class');
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Add to Class</span>
                                </button>
                              </div>
                              <div v-else>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    current = stu;
                                    $bvModal.show('add-placemet-to-class');
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Re Add to Class</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="reversePlacement(stu)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Reverse Placement</span>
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
                :session="filters.session_id"
              />
            </b-modal>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Create from "./Partials/Create";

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
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Create,
    // Edit,
    // SpecialPlacement,
    VueElementLoading,
  },
  props: ["migrate", "prev_ses_term"],
  data() {
    return {
      heading: "BECE Placement",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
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
      session: {},
    };
  },
  methods: {
    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
          this.filters.session_id = this.$page.props.active_session.session.id;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getPaginatedStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("admission.admin.bece.placement.paginated_placed");
      axios
        .post(uri, { filters: this.filters, unplaced: true })
        .then((res) => {
          this.loading = false;
          this.all_students = res.data;
          // this.analytics = res.data.analytics
        })
        .catch((err) => {
          this.loading = false;
          if (err.response.status == 405) {
            this.all_students.data = []; // return this.$swal("NO RECORD FOUND!!!");
          }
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

    reversePlacement(current) {
      this.$swal({
        icon: "warning",
        title: "Reverse student placement",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let payload = {
            data: current,
            session_id: this.filters.session_id,
          };
          axios
            .post(
              this.route("admission.admin.bece.placement.reverse_placement"),
              payload
            )
            .then((res) => {
              this.loading = false;
              this.getPaginatedStudents();
              toastr.success("Placement reversed successfully");
            })
            .catch((err) => {
              toastr.error("Unable to reverse placement");
              this.loading = false;
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
  },
  computed: {},
  mounted() {
    this.getAllSession();
    this.getPaginatedStudents();
    this.filters.session_id = this.$page.props.active_session.session.id;
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
