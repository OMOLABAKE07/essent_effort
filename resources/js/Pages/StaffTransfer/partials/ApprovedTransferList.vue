<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Approved Transfer List &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill
            ><i class="fa fa-question" aria-hidden="true"></i
          ></b-badge>
        </div>
        <b-popover
          :target="'subTchManager'"
          :placement="'right'"
          title="Transfer List"
          triggers="hover focus"
          :content="'Below is a list of Staff waiting for their transfer to be approved or declined'"
        >
        </b-popover>

        <div class="card-body">
          <div class="row mb-4 d-flex justify-content-center">
            <div class="col-md-4">
              <div class="card mb-3 widget-chart widget-chart2">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title">
                      <span
                        class="text-center"
                        style="color: #89ae3b; font-size: 14px"
                      >
                        Transfer Initiated
                      </span>
                      <span
                        class="widget-numbers text-dark text-center acttxt"
                        style="font-weight: 800; font-size: 13px"
                      >
                        {{
                          teacher_analytics && teacher_analytics.totalInitiated
                        }}
                      </span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7"
                      style="border-left: 1px solid black; padding-left: 50px"
                    >
                      <span>
                        Pry. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.primaryInitiated
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Jnr. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.JuniorInitiated
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Snr. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.SeniorInitiated
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Cmb. -
                        <span
                          class="text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.combinedInitiated
                          }}
                        </span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title">
                      <span
                        class="text-center"
                        style="color: #89ae3b; font-size: 14px"
                      >
                        Approved
                      </span>
                      <span
                        class="widget-numbers text-dark text-center acttxt"
                        style="font-weight: 800; font-size: 13px"
                      >
                        {{
                          teacher_analytics && teacher_analytics.approvedTotal
                        }}
                      </span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7"
                      style="border-left: 1px solid black; padding-left: 50px"
                    >
                      <span>
                        Pry. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.approvedPrimary
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Jnr. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.approvedJunior
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Snr. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.approvedSenior
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Cmb. -
                        <span
                          class="text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.approvedCombined
                          }}
                        </span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="col-md-4">
              <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title">
                      <span class="text-center" style="color: #89ae3b">
                        Pending
                      </span>
                      <span
                        class="widget-numbers text-dark text-center acttxt"
                        style="font-weight: 800; font-size: 13px"
                      >
                        {{
                          teacher_analytics && teacher_analytics.pendingTotal
                        }}
                      </span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7"
                      style="border-left: 1px solid black; padding-left: 50px"
                    >
                      <span>
                        Pry. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.pendingPrimary
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Jnr. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics && teacher_analytics.pendingJunior
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Snr. -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics && teacher_analytics.pendingSenior
                          }}
                        </span>
                      </span>
                      <br />
                      <span>
                        Cmb. -
                        <span
                          class="text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{
                            teacher_analytics &&
                            teacher_analytics.pendingCombined
                          }}
                        </span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
          <div class="row mb-3 px-4 my-4">
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Sessions</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.session_id"
                  @change="getTransferList()"
                >
                  <option value="">--Choose Session--</option>
                  <option v-for="se in sessions" :value="se.id" :key="se.id">
                    {{ se.session_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Staff Type Filter</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.user_type"
                  @change="getTransferList(filters)"
                >
                  <option value="">--select--</option>
                  <option value="non_teaching">Non teaching</option>
                  <option value="teaching">Teaching</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">LGA</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.lga"
                  @change="getTransferList()"
                >
                  <option value="">-- choose one --</option>
                  <option
                    v-for="(lg, index) in lgas"
                    :key="index"
                    :value="lg.id"
                  >
                    {{ lg.lganame }}
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Cat.</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_category"
                  @change="getTransferList()"
                >
                  <option value="">-- choose type --</option>
                  <option value="public">Public</option>
                  <option value="aprivate">A.Private</option>
                  <option value="uprivate">U.Private</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Search</span>
                </div>
                <input
                  type="text"
                  v-model="filters.search"
                  @keyup="getTransferList()"
                  class="form-control"
                  id=""
                  placeholder="Search by school name"
                />
              </div>
            </div>
          </div>
          <div class="row justify-content-center">
            <div class="col-md-12">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div
                class="table-responsive"
                v-if="
                  transfer_list &&
                  transfer_list.data &&
                  transfer_list.data.length > 0
                "
              >
                <table class="table table-hover table-bordered">
                  <thead>
                    <th>#</th>
                    <th class="text-center">Teacher Details</th>
                    <th class="text-center">Transferred from</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Transferred to</th>
                    <!-- <th class="text-center" >Status</th> -->
                    <th class="text-center">Action</th>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(user, index) in transfer_list.data"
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
                                :src="user && user.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  user &&
                                  user.lname +
                                    " " +
                                    user.fname +
                                    " " +
                                    user.mname
                                }}
                                <!-- <span class="badge badge-danger">{{ user && user.userid }}</span> -->
                              </div>
                              <div>
                                <span class="badge badge-danger">{{
                                  user && user.userid
                                }}</span>
                                {{ " " + user && user.sex }}
                              </div>
                            </div>
                            <div class="widget-content-right"></div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="user && user.prev_sch_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ user && user.prev_sch_name }}
                                <span class="badge badge-danger">{{
                                  user && user.prev_sch_code
                                }}</span>
                              </div>

                              <div class="widget-subheading">
                                {{ user && user.prev_sch_lga + " LGA" }} &nbsp;
                                ( {{ user && user.old_sch_type }} )
                              </div>
                              <span>
                                <strong> Initiated on: </strong>
                                {{
                                  user &&
                                  user.created_at | moment("dddd, MMMM Do YYYY")
                                }}
                              </span>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td class="text-center" style="vertical-align: middle">
                        {{ user.session_name }}
                        <div
                          :class="{
                            'text-info': user.status == 'pending',
                            'text-danger': user.status == 'declined',
                            'text-success': user.status == 'approved',
                          }"
                        >
                          <i
                            class="fa fa-arrow-right fa-2x mt-2 mb-2"
                            aria-hidden="true"
                          ></i>
                        </div>
                        <span
                          class="badge"
                          :class="{
                            'badge-info': user.status == 'pending',
                            'badge-danger': user.status == 'declined',
                            'badge-success': user.status == 'approved',
                          }"
                        >
                          {{ user.status }}
                        </span>
                      </td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="user && user.new_sch_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ user && user.new_sch_name }}
                                <span class="badge badge-danger">{{
                                  user && user.new_sch_code
                                }}</span>
                              </div>

                              <div class="widget-subheading">
                                {{ user && user.new_sch_lga + " LGA" }} &nbsp; (
                                {{ user && user.new_sch_type }} )
                              </div>
                              <div v-if="user.status == 'approved'">
                                <strong> Approved on:</strong>
                                {{
                                  user &&
                                  user.updated_at | moment("dddd, MMMM Do YYYY")
                                }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>

                      <!-- <td>
                              <span class="badge" :class="{'badge-info':user.status == 'pending', 'badge-danger' : user.status == 'declined', 'badge-success' : user.status == 'approved'}"  >
                                  {{user.status}}
                              </span>
                            </td> -->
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
                            <!-- <div
                              v-if="
                                user.status == 'pending' ||
                                user.status == 'declined'
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="approveTransfer(user)"
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Approve Transfer</span>
                              </button>
                            </div> -->
                            <!-- <div v-if="user.status == 'pending'">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="declineTransfer(user)"
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Decline Transfer</span>
                              </button>
                            </div> -->

                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('treat-transfer');
                                  staff_no = user;
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Treat Transfer</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="alert alert-info text-center" v-else>
                <h3>No record found</h3>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <pagination
            :links="transfer_list.links"
            v-on:fetchDataFrom="getNextPage($event)"
          ></pagination>
        </div>
      </div>
    </div>
    <!-- Transfer TEACHER  Modal -->
    <b-modal id="make-transfer" size="lg" hide-footer title="Make Transfer">
      <Transfer
        :my_modal="this.$bvModal"
        @transfer-created="getTransferList()"
      />
    </b-modal>

    <b-modal id="treat-transfer" size="xl" hide-footer title="Treat Transfer">
      <TreatTransfer
        :my_modal="this.$bvModal"
        :staff_no="staff_no"
        @transfer-treated="getTransferList()"
      />
    </b-modal>
    <!-- END Transfer TEACHER  Modal -->
  </div>
</template>

<script>
import Transfer from "./Transfer";
import TreatTransfer from "./TreatTransfer";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import moment from "moment";
export default {
  components: {
    Transfer,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Pagination,
    toastr,
    TreatTransfer,
  },
  props: ["my_modal", "data", "staff_no"],

  data: () => ({
    heading: "TEACHER TRANSFER",
    subheading: "Transfer Teachers to other schools",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    currentTab: "tab1",
    transfer_list: {},
    // my_modal: Object,
    lgas: {},
    filters: {},
    school_type: {},
    sessions: {},
    schools_data: {},
    teacher_analytics: {},
    // staff_no: {},
  }),
  methods: {
    closeMe() {
      this.$bvModal.hide("treat-transfer");
    },

    getNextPage(k) {
      this.getTransferList(this.filters, k);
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
          let url = this.route("staff_transfer.approveTransfer", {
            id: data.userid,
            staff_transfers_id: data.staff_transfers_id,
          });
          axios
            .post(url)
            .then((res) => {
              this.loading = false;
              toastr.success("Transfer Approved Successfully");
              this.getTransferList();
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Unable approve transfer");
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

    declineTransfer(data) {
      this.$swal({
        icon: "warning",
        title: "Decline Transfer",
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
          let url = this.route("staff_transfer.declineTransfer", {
            id: data.userid,
            staff_transfers_id: data.staff_transfers_id,
          });
          axios
            .post(url)
            .then((res) => {
              this.loading = false;
              this.getTransferList();
              toastr.success("Transfer declined Successfully");
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Unable to decline transfer");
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

    TreatTeacherAnalyticData(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("core.users.teachers.teachers-treat-analytics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.teacher_analytics = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getTransferList(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("staff_transfer.get_transfer_list_approved");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.transfer_list = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getSessions() {
      var url = this.route("core.structure.calendar.session.index");
      axios
        .get(url)
        .then((res) => {
          this.sessions = res.data.data;
          var activeSes = this.sessions.filter((ele) => {
            return ele.status == "active";
          });
          this.filters.session_id = activeSes[0] && activeSes[0].id;
        })
        .catch((err) => {});
    },
    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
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
  },
  mounted() {
    this.getSessions();
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getTransferList();
    this.TreatTeacherAnalyticData();
  },
};
</script>

<style></style>