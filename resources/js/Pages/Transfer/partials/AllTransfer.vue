<template>
  <div class="card">
    <div class="card-body">
      <div class="row">
        <div class="col">
          <div class="box shadow-sm">
            <table class="table table-borderless">
              <th width="50%" class="border-right">
                <span class="h5 text-primary"
                  >All <br />
                  Transfer</span
                >
              </th>
              <br />
              <th width="50%">
                <span class="h5 text-danger">{{
                  analytics.total_transfer || 0
                }}</span>
              </th>
            </table>
          </div>
        </div>
        <div class="col">
          <div class="box shadow-sm">
            <table class="table table-borderless">
              <th width="50%" class="border-right">
                <span class="h5 text-primary"
                  >Processed <br />
                  Transfer</span
                >
              </th>
              <br />
              <th width="50%">
                <span class="h5 text-danger">{{
                  analytics.processed_transfer || 0
                }}</span>
              </th>
            </table>
          </div>
        </div>
        <div class="col">
          <div class="box shadow-sm">
            <table class="table table-borderless">
              <th width="50%" class="border-right">
                <span class="h5 text-primary"
                  >Approved <br />
                  Transfer</span
                >
              </th>
              <th width="50%">
                <span class="h5 text-danger">{{
                  analytics.approved_transfer || 0
                }}</span>
              </th>
            </table>
          </div>
        </div>
        <div class="col">
          <div class="box shadow-sm">
            <table class="table table-borderless">
              <th width="50%" class="border-right">
                <span class="h5 text-primary"
                  >Declined <br />
                  Transfer</span
                >
              </th>
              <th width="50%">
                <span class="h5 text-danger">{{
                  analytics.declined_transfer || 0
                }}</span>
              </th>
            </table>
          </div>
        </div>
      </div>
      <!-- <form @submit.prevent="getTransferHistory"> -->
      <div class="row mb-3 mt-4">
        <div class="col-md-4 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Session Term</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.session_term_id"
            >
              <option value="">--select--</option>
              <option
                v-for="item in session_term"
                :key="item.id"
                :value="item.id"
              >
                {{ item.session_name }} {{ item.term_name }}
              </option>
            </select>
          </div>
        </div>
        <!-- v-if="$page.props.auth.user.user_type_id == 1" -->

        <div class="col-md-4 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">LGA</span>
            </div>
            <select class="form-control custom-select" v-model="filters.lga">
              <option value="">-- choose one --</option>
              <option
                v-for="(lg, index) in localGovt"
                :key="index"
                :value="lg.id"
              >
                {{ lg.lganame }}
              </option>
            </select>
          </div>
        </div>
        <!-- v-if="$page.props.auth.user.user_type_id == 1" -->
        <div class="col-md-4 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Type</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.school_type_id"
            >
              <option value="">-- choose type --</option>
              <option
                v-for="(typ, index) in school_type"
                :key="index"
                :value="typ.id"
              >
                {{ typ.type }}
              </option>
            </select>
          </div>
        </div>
        <div
          class="col-md-3 mb-2"
          v-if="$page.props.auth.user.user_type_id == 1"
        >
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Current Class</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.class_id"
            >
              <option value="">-- choose --</option>
              <option v-for="(c, i) in classes" :value="c.id" :key="i">
                {{ c.name }}
              </option>
            </select>
          </div>
        </div>
        <div class="col-md-3 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Transfer Status</span>
            </div>
            <select class="form-control custom-select" v-model="filters.status">
              <option value="">-- Filter Status --</option>
              <option value="released">Released</option>
              <option value="declined">Declined</option>
              <option value="pending">Pending</option>
            </select>
          </div>
        </div>
        <!-- <div
          class="col-md-4 mb-2"
          v-if="
            $page.props.auth.user.user_type_id == 1 &&
            (filters.lga != null || filters.school_type != null)
          "
        >
          <v-select
            label="school_name"
            v-model="filters.school_id"
            :options="schools"
           
          ></v-select>
        </div> -->
        <!-- v-if="$page.props.auth.user.user_type_id == 1" -->
        <div class="col-md-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Search School</span>
            </div>
            <input
              type="text"
              v-model="filters.search"
              class="form-control"
              id=""
              placeholder="Search by school name, school_code"
            />
            <div class="input-group-append">
              <button
                class="btn btn-primary"
                @click="getTransferHistory(filters)"
              >
                Search
              </button>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <button
            class="btn btn-success px-5"
            @click="getTransferHistory(filters)"
          >
            FETCH
          </button>
        </div>
      </div>

      <div class="card mt-4 mb-3">
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="table-responsive-sm">
                <table
                  class="table table-sm table-striped table-bordered table-hover bordered"
                  v-if="quickTransfer.data && quickTransfer.data.length > 0"
                >
                  <thead>
                    <th style="background-color: darkseagreen">#</th>
                    <th
                      style="background-color: darkseagreen"
                      class="text-center"
                    >
                      User Details
                    </th>
                    <th
                      class="text-center"
                      style="background-color: blanchedalmond"
                    >
                      Previous School
                    </th>
                    <th
                      style="background-color: darkseagreen"
                      class="text-center"
                    >
                      Session
                    </th>
                    <th
                      style="background-color: aquamarine"
                      class="text-center"
                    >
                      Current School
                    </th>
                    <th
                      style="background-color: darkseagreen"
                      class="text-center"
                    >
                      Transfer Status
                    </th>
                    <th style="background-color: darkseagreen">Action</th>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(user, index) in quickTransfer.data"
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
                                :src="
                                  user.user &&
                                  user.user.image + '?timestamp=' + Date.now()
                                "
                                alt=""
                                class="rounded"
                              />
                              <!-- <img
                                width="42"
                                height="50"
                                src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                                alt=""
                              /> -->
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  user.user &&
                                  user.user.lname +
                                    " " +
                                    user.user.fname +
                                    " " +
                                    user.user.mname
                                }}
                                <!-- ADEJUMOBI Samuel -->
                              </div>
                              <div class="widget-subheading">
                                {{ user.user && user.user.sex }}
                                <!-- male Christian -->
                                {{ user.user && user.user.religion }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                <!-- 2023G120030063 -->
                                {{ user.user && user.user.userid }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td style="background-color: #eff2ef">
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <!-- <img
                                width="42"
                                height="50"
                                src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                                alt=""
                              /> -->

                              <img
                                width="42"
                                height="50"
                                :src="
                                  user.previous_school &&
                                  user.previous_school.school_logo +
                                    '?timestamp=' +
                                    Date.now()
                                "
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                <!-- TALENTED KIDDIES MONTESSORI -->
                                {{
                                  user.previous_school &&
                                  user.previous_school.school_name
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{
                                  user.previous_school &&
                                  user.previous_school.lga.lganame + " LGA"
                                }}
                                <!-- Yewa South LGA -->
                              </div>
                              <div class="widget-subheading">
                                {{
                                  user.previous_school &&
                                  user.previous_school.school_type.type
                                }}
                                ({{
                                  user.previous_school &&
                                  user.previous_school.school_category
                                }})

                                <!-- Primary School (private) -->
                              </div>
                              <div class="widget-subheading">
                                {{
                                  user.previous_school &&
                                  user.previous_school.class &&
                                  user.previous_school.class.class_school &&
                                  user.previous_school.class.class_school
                                    .class_description[0].class_programme[0]
                                    .classess[0].name
                                }}
                                {{
                                  user.previous_school &&
                                  user.previous_school.class &&
                                  user.previous_school.class.class_school &&
                                  user.previous_school.class.class_school
                                    .class_description[0].name
                                }}

                                <!-- Primary School (private) -->
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div>
                                <!-- {{
                                  user.previous_school &&
                                  user.previous_school.class &&
                                  user.previous_school.class.class_school &&
                                  user.previous_school.class.class_school
                                    .class_description[0].class_programme[0]
                                    .classess[0].name
                                }}
                                {{
                                  user.previous_school &&
                                  user.previous_school.class &&
                                  user.previous_school.class.class_school &&
                                  user.previous_school.class.class_school
                                    .class_description[0].name
                                }} -->
                                <!-- PRY 6 A -->
                              </div>
                              <div class="badge badge-danger mt-3">
                                {{
                                  user.previous_school &&
                                  user.previous_school.school_code
                                }}
                                <!-- E21151 -->
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td class="text-center" style="vertical-align: middle">
                        {{
                          user.session_term &&
                          user.session_term.session.session_name
                        }}({{
                          user.session_term && user.session_term.term.term_name
                        }})
                        <!-- 2022/2023(Third Term) -->

                        <div
                          :class="{
                            'text-info': user.from_status == 'pending',
                            'text-danger': user.from_status == 'declined',
                            'text-success': user.from_status == 'released',
                          }"
                        >
                          <i
                            class="fa fa-arrow-right fa-2x mt-2 mb-2"
                            aria-hidden="true"
                          ></i>
                          <!-- <i v-if="ap.status == 'declined'" class="fa fa-arrow-left fa-2x mt-2 mb-2" aria-hidden="true"></i> -->
                          <!-- <i v-if="ap.status == 'approved'" class="fa fa-arrow-left-right"></i> -->
                        </div>
                        <!-- <span
                          class="badge"
                          :class="{
                            'badge-info': user.from_status == 'pending',
                            'badge-danger': user.from_status == 'declined',
                            'badge-success': user.from_status == 'released',
                          }"
                        >
                          {{ user.from_status }}
                        </span> -->
                      </td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <!-- <img
                                width="42"
                                height="50"
                                src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                                alt=""
                              /> -->
                              <img
                                width="42"
                                height="50"
                                :src="
                                  user.school &&
                                  user.school.school_logo +
                                    '?timestamp=' +
                                    Date.now()
                                "
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                <!-- Olujumobi KIDDIES agbaje -->
                                {{ user.school && user.school.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{
                                  user.school &&
                                  user.school.lga.lganame + " LGA"
                                }}
                                <!-- Yewa South LGA -->
                              </div>
                              <div class="widget-subheading">
                                {{
                                  user.school && user.school.school_type.type
                                }}
                                ({{
                                  user.school && user.school.school_category
                                }})
                                <!-- Primary School (private) -->
                              </div>
                              <div class="widget-subheading">
                                {{
                                  user.class_school &&
                                  user.class_school.class_description[0]
                                    .class_programme[0].classess[0].name
                                }}
                                {{
                                  user.class_school &&
                                  user.class_school.class_description[0].name
                                }}
                                <span
                                  v-if="
                                    user &&
                                    user.class_school &&
                                    user.class_school.class_description[0]
                                      .class_programme[0].programme[0]
                                      .division_id == 5
                                  "
                                >
                                  {{
                                    user.class_school &&
                                    user.class_school.class_description[0]
                                      .class_programme[0].programme[0].name
                                  }}
                                </span>

                                <!-- Primary School (private) -->
                              </div>
                            </div>

                            <div class="widget-content-right">
                              <div>
                                <!-- {{
                                  user.class_school &&
                                  user.class_school.class_description[0]
                                    .class_programme[0].classess[0].name
                                }}
                                {{
                                  user.class_school &&
                                  user.class_school.class_description[0].name
                                }} -->
                                <!-- PRY 6 A -->
                              </div>
                              <div class="badge badge-danger mt-3">
                                {{ user.school && user.school.school_code }}
                                <!-- E21151 -->
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <!-- <td>
                        {{
                          user.class_school &&
                          user.class_school.class_description[0]
                            .class_programme[0].classess[0].name
                        }}
                        {{
                          user.class_school &&
                          user.class_school.class_description[0].name
                        }}
                      </td> -->
                      <!-- <td>
                      {{
                        user.session_term &&
                        user.session_term.session.session_name
                      }}({{
                        user.session_term && user.session_term.term.term_name
                      }})
                    </td> -->
                      <!-- <td>
                      <span
                        class="badge"
                        :class="{
                          'badge-info': user.from_status == 'pending',
                          'badge-danger': user.from_status == 'declined',
                          'badge-success': user.from_status == 'released',
                        }"
                      >
                        {{ user.from_status }}
                      </span>
                    </td>
                    <td>
                      <span
                        class="badge"
                        :class="{
                          'badge-info': user.to_status == 'pending',
                          'badge-danger': user.to_status == 'declined',
                          'badge-success': user.to_status == 'accept',
                        }"
                      >
                        {{ user.to_status }}
                      </span>
                    </td> -->
                      <td class="text-center" style="vertical-align: middle">
                        <span
                          class="badge"
                          :class="{
                            'badge-info': user.from_status == 'pending',
                            'badge-danger': user.from_status == 'declined',
                            'badge-success': user.from_status == 'released',
                          }"
                        >
                          {{ user.from_status }}
                          <!-- Released -->
                        </span>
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
                              tapproveTransferype="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="
                                changeStatus(
                                  user.user_id,
                                  user.from_status,
                                  user.previous_school &&
                                    user.previous_school.id
                                )
                              "
                            >
                              <i
                                class="pe-7s-note icon-gradient bg-grow-early mr-2"
                              ></i>
                              <span v-if="user.from_status == 'released'"
                                >Decline</span
                              >
                              <span
                                v-if="
                                  user.from_status == 'pending' ||
                                  user.from_status == 'declined'
                                "
                                >Release</span
                              >
                            </button>
                            <!-- <div v-if="user.from_status == 'released'">
                              <button
                                tapproveTransferype="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="addToClass(user)"
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Add to class</span>
                              </button>
                            </div>
                            <div v-else class="text-center font-weight-bold">
                              <span class="text-danger">Awaiting Approval</span>
                            </div>
                            <div>
                              <button
                                tapproveTransferype="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  getCurrentInfo(user);
                                  $bvModal.show('details');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Details</span>
                              </button>
                            </div> -->
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <div class="alert alert-info text-center" v-else>
                  <h3>No record found</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <pagination
        :links="quickTransfer.links"
        v-on:fetchDataFrom="getNextPage($event)"
      ></pagination>
    </div>
    <!-- Add student to  class -->
    <b-modal id="make-transfer" size="lg" hide-footer title="Make Transfer">
      <Transfer
        :my_modal="this.$bvModal"
        :school_id="$page.props.auth.school.id"
        @transfer-created="getQuickTransferHistory()"
      />
    </b-modal>

    <!-- Add student to  class -->
    <!-- <b-modal id="change-class" size="md" hide-footer title="Add Students to Class">
    <ChangeClass :my_modal="this.$bvModal" :school_id="$page.props.auth.school.id" :programmes="school_programmes" :user="user_info.user_id" @students-class-changed="getRegisteredStudents(filters)" />
    </b-modal> -->

    <!-- Add student to  class -->
    <b-modal id="details" size="md" hide-footer title="Details">
      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="alert alert-info">
          <pre v-if="user_info.comment">
                {{ user_info.comment }}
            </pre
          >
          <span>No Record Found</span>
        </div>
      </div>
    </b-modal>
    <!-- END Add student to  class -->
  </div>
</template>

<script>
import Transfer from "./Transfer";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
import ChangeClass from "../../Core/Registration/Partials/ChangeClass.vue";
import Pagination from "@/Layout/Components/Pagination";

export default {
  components: {
    Transfer,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    toastr,
    ChangeClass,
    "v-select": vSelect,
    Pagination,
  },
  data: () => ({
    heading: "OUTWARD STUDENT TRANSFER",
    subheading: "Transfer Student to other schools",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    quickTransfer: { data: [] },
    currentTab: "tab1",
    my_modal: Object,
    schools: [],
    school_programmes: {},
    user_info: {},
    analytics: {},
    filters: {
      // school_category: "private",
      // lga: "",
      // search: "",
      // school_type_id: "",
      // session_term_id: "",
      // school_type:
    },
    session_term: {},
    lgas: {},
    school_adm_cat: {},
    school_type: {},
    localGovt: {},
    classes: {},
  }),
  methods: {
    getTransferHistory2() {
      var school_id =
        this.filters.school_id && this.filters.school_id.id > 0
          ? this.filters.school_id.id
          : this.$page.props.auth.school.id;
      // console.log('here',this.filters);
      // if (school_id > 0) {
      this.loading = true;
      let uri = route("transfer.analytic_admin", { school_id: school_id });
      axios
        .post(uri, this.filters)
        .then((res) => {
          this.analytics = res.data.data;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          // toastr.error("Unable to create student");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },
    getTransferHistory(filters = null, url = false) {
      var school_id =
        this.filters.school_id && this.filters.school_id.id > 0
          ? this.filters.school_id.id
          : this.$page.props.auth.school.id;
      // console.log('my ',this.filters);
      // if (school_id > 0) {
      this.loading = true;

      let uri = url
        ? url
        : this.route("transfer.inward_history", {
            school_id: school_id,
          });
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.quickTransfer = res.data.data;
          this.getTransferHistory2();
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          // toastr.error("Unable to create student");
        })
        .finally(() => {
          this.loading = false;
        });
      // }
    },
    getNextPage(k) {
      this.getTransferHistory(this.filters, k);
    },
    getClass() {
      this.load_analytics = true;

      let url = this.route("api.get_high_class");
      axios
        .get(url)
        .then((res) => {
          this.classes = res.data.data;
          this.load_analytics = false;
        })
        .catch((err) => {
          this.load_analytics = false;
        });
    },
    approveTransfer(data) {
      this.$swal({
        icon: "warning",
        title: "Approve Transfer",
        text: "Are you sure you want to Perform this operation ?",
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
          let url = this.route("quick_transfer.approveTransfer", {
            id: data.id,
          });
          axios
            .post(url)
            .then((res) => {
              this.loading = false;
              toastr.success("Transfer Updated Successfully");
              this.getTransferHistory();
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Unable to create student");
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
    addToClass(data) {
      this.$swal({
        icon: "warning",
        title: "Approve Transfer",
        text: "Are you sure you want to Perform this operation ?",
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
          let url = this.route("transfer.approveTransfer");
          axios
            .post(url, data)
            .then((res) => {
              this.loading = false;
              toastr.success("Transfer Updated Successfully");
              this.getTransferHistory();
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Unable to create student");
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
    getCurrentInfo(data) {
      this.user_info = data;
    },

    changeStatus(id, status, school_id) {
      let data = {
        user_id: id,
        status: status,
        school_id: school_id,
      };
      this.$swal({
        icon: "warning",
        title: status == "released" ? "Decline Transfer" : "Release Transfer",
        text: "Are you sure you want to Perform this operation ?",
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
          let url = this.route("transfer.change_status");
          axios
            .post(url, data)
            .then((res) => {
              this.loading = false;
              this.getTransferHistory();
              // this.getQuickTransferHistory();
              toastr.success("Transfer Record deleted Successfully");
            })
            .catch((err) => {
              this.loading = false;
              toastr.error(err.response.data.message);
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

    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        res.data.data.forEach((element) => {
          if (element.status == "active")
            this.filters.session_term_id = element.id;
        });
      });
    },
    getAnalytics() {
      // alert("here");
      if (this.filters.session_term_id) this.$emit("filters", this.filters);
    },

    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },

    getSchoolAdmissionCategory() {
      var url = this.route(
        "core.structure.school.get_school_admission_category"
      );
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data;
        })
        .catch((err) => {});
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    getSchool(filters = null) {
      // if (filters != null) filters.school_type = filters.school_type_id;

      this.loading = true;
      let uri = this.route("core.structure.school.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getSessionTerm();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
    this.fetchMoestLgas();
    this.getTransferHistory();
    this.getClass();
    // this.getTransferHistory2();
  },
};
</script>

<style scoped>
.bordered td {
  border: 1px solid #8f98a0;
}
.box {
  padding: 10px;
  text-align: center;
  background: white;
  border-radius: 7px;
  transition: all 0.5s linear;
}
.box:hover {
  padding: 12px;
  background: #fafff8;
}
</style>
