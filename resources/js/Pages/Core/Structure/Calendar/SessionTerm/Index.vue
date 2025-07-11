<template>
  <div>
    <div class="main-card mb-3 mt-3 card shadow-none">
      <VueElementLoading :active="SessTermLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage Session/Term
        </div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="has_permission('core.structure.calendar.create')" >
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-session-term')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Set Session/Term</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
          <div class="row">
            <div class="col-sm-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session Filter</span>
                </div>
                <select class="form-control custom-select" v-model="filter.session_id" @change="requery()">
                  <option value="">-- Select Session -- </option>
                  <option v-for="s in sessions" :key="s.id" :value="s.id">
                    {{s.session_name}}
                  </option>
                </select>
                </div>
            </div>
            
          </div>
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="40%">Session/Term</th>
              <th width="10%">Status</th>
              <th width="10%">Enable Result Upload</th>
              <th width="10%">Enable Attendance</th>
              <th width="10%">Enable  Allocation</th>
              <th width="5%">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(ses_term, index) in sesterm.data" :key="ses_term.id" :value="ses_term.id">
              <td>{{index+1}}</td>
              <td>{{ses_term.session.session_name}} - {{ses_term.term.term_name}}</td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill"
                  :class="{'badge-success': ses_term.status == 'active',
                                            'badge-danger': ses_term.status == 'inactive' }"
                >{{ses_term.status}}</div>
              </td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill"
                  :class="{'badge-success': ses_term.enable_result_upload == 'yes',
                            'badge-danger': ses_term.enable_result_upload == 'no' }"
                >{{ses_term.enable_result_upload}}</div>
              </td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill"
                  :class="{'badge-success': ses_term.enable_attendance == 'yes',
                            'badge-danger': ses_term.enable_attendance == 'no' }"
                >{{ses_term.enable_attendance}}</div>
              </td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill"
                  :class="{'badge-success': ses_term.enable_allocation == 'yes',
                            'badge-danger': ses_term.enable_allocation == 'no' }"
                >{{ses_term.enable_allocation}}</div>
              </td>
              <td>
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="has_permission('core.structure.calendar.update')">
                  <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                    <span slot="button-content">
                      <font-awesome-icon icon="th" />
                    </span>
                    <div v-if="ses_term.status == 'inactive'">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeSesTermStatus(ses_term, 'active')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Activate Session/Term</span>
                      </button>
                    </div>
                    <div v-if="ses_term.status == 'active' ">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeSesTermStatus(ses_term, 'inactive')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Deactivate Session/Term</span>
                      </button>
                    </div>
                    <div v-if="ses_term.enable_allocation == 'no' ">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeAllocationStatus(ses_term, 'yes')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Enable Allocation</span>
                      </button>
                    </div>
                    <div v-if="ses_term.enable_allocation == 'yes' ">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeAllocationStatus(ses_term, 'no')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Disable Allocation</span>
                      </button>
                    </div>
                    <div v-if="ses_term.enable_attendance == 'yes' ">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeAttendanceStatus(ses_term, 'no')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Disable Attendance</span>
                      </button>
                    </div>
                     <div v-if="ses_term.enable_attendance == 'no' ">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeAttendanceStatus(ses_term, 'yes')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Enable Attendance</span>
                      </button>
                    </div>
                    <div v-if="ses_term.enable_result_upload == 'yes' ">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeResultUploadStatus(ses_term, 'no')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Disable Result Upload</span>
                      </button>
                    </div>
                     <div v-if="ses_term.enable_result_upload == 'no' ">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeResultUploadStatus(ses_term, 'yes')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Enable Result Upload</span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="card-footer">
        <pagination :links="sesterm.links" @fetchDataFrom="getNextPage($event)"></pagination>
     </div>
    </div>

    <b-modal id="create-session-term"  hide-footer size="md" title="Create Session Term">
        <CreateSessionTerm :sessions="sessions" :my_modal="this.$bvModal" :terms="terms" @session_term_created="getSessionTerm" />
    </b-modal>
  </div>
</template>
<script>

import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/Layout/Components/Pagination";
import CreateSessionTerm from "./Partials/create.vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    CreateSessionTerm,
    Spinner,
    Pagination
  },

  data: () => ({
    SessTermLoading: false,
    sessions: {},
    terms: {},
    sesterm: {},
    ses: {},
    filter: {},
    showBtn: false,
    filters: {
      name: { value: "", keys: [module.name] },
    },
    sub_school_id: ""
  }),

  methods: {
    getSessionTerm(filters = null, url = false) {
      this.SessTermLoading = true;
      let uri = url ? url : this.route("core.structure.calendar.session.term.paginated")
      axios
        .post(uri,{filters: filters})
        .then((rs) => {
            if(rs.data.status) {
                this.sesterm = rs.data.data;
                // console.log(this.sesterm)
            }
        })
        .catch((err) => {
            swal("Error", "Unable to fetch session-term", "error");
        })
        .finally(() => {
            this.SessTermLoading = false;
        });
    },
    requery() {
        this.getSessionTerm(this.filter);
    },
    getAllSession() {
      axios
        .get(this.route("core.structure.calendar.session.index"))
        .then((res) => {
            if(res.data.status){
                this.sessions = res.data.data;
            }
        })
        .catch((err) => {
          swal("Error", "Unable to fetch all sessions", "error");
        })
        .finally(() => {
            this.loading = false;
        });
    }, 
    getNextPage(k) {
      this.getSessionTerm(k);
    },
    getTerm() {
      axios
        .get(this.route("core.structure.calendar.term.index"))
        .then((rs) => {
            if(rs.data.status) {
                this.terms = rs.data.data;
            }
        })
        .catch((err) => {
          swal("Error", "Unable to fetch terms", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
   
    closeMe() {
      this.my_modal.hide("Create-session-term");
    },
    showAdded(){
      this.reloadData();
      this.showBtn = false;
    },
    changeSesTermStatus(sesterm, status) {
      this.$swal({
        icon: "warning",
        title: "Change Session-Term Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.SessTermLoading = true;
          axios
            .get(this.route('core.structure.calendar.session.term.status')+'?id='+
                sesterm.id +
                "&status=" +
                status)
            .then((response) => {
              toastr.success('Status Change');
              this.getSessionTerm();
              this.SessTermLoading = false;
               eventBus.$emit("sestermCreated");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.SessTermLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    changeAllocationStatus(sesterm, status) {
      this.$swal({
        icon: "warning",
        title: "Change Allocation Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.SessTermLoading = true;
          axios
            .get(this.route('core.structure.calendar.session.term.manage_allocation')+'?id='+
                sesterm.id +
                "&status=" +
                status)
            .then((response) => {
              toastr.success('Allocation Status Changed');
              this.getSessionTerm();
              this.SessTermLoading = false;
               eventBus.$emit("sestermCreated");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.SessTermLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    changeAttendanceStatus(sesterm, status) {
      this.$swal({
        icon: "warning",
        title: "Change Attendance Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.SessTermLoading = true;
          axios
            .get(this.route('core.structure.calendar.session.term.manage_attendance')+'?id='+
                sesterm.id +
                "&status=" +
                status)
            .then((response) => {
              toastr.success('Attendance Status Changed');
              this.getSessionTerm();
              this.SessTermLoading = false;
               eventBus.$emit("sestermCreated");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.SessTermLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    changeResultUploadStatus(sesterm, status) {
      this.$swal({
        icon: "warning",
        title: "Change Result Upload Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.SessTermLoading = true;
          axios
            .get(this.route('core.structure.calendar.session.term.manage_upload_status')+'?id='+
                sesterm.id +
                "&status=" +
                status)
            .then((response) => {
              toastr.success('Result Upload Status Changed');
              this.getSessionTerm();
              this.SessTermLoading = false;
               eventBus.$emit("sestermCreated");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.SessTermLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    reloadData() {
        this.getAllSession();
        this.getTerm();
        this.getSessionTerm();
    },
  },
  mounted: function () {
    // console.log(this.sesterm)
  },
  created: function () {
     this.reloadData();
  },
};
</script>
