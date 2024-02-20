<template>
  <div>
    <div class="laert alert-info p-2 mb-3">
      <h4 style="font-size: 13px; font-weight: 900">
        Learner coming into your school
      </h4>
    </div>
    <div class="content">
      <form @submit.prevent="getTransferHistory">
        <div class="row mb-3 p-3">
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
          <div class="col-md-4" v-if="$page.props.auth.user.user_type_id == 1">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">LGA</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.lga"
                @change="getSchool(filters)"
              >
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
          <div class="col-md-4" v-if="$page.props.auth.user.user_type_id == 1">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Type</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.school_type_id"
                @change="getSchool(filters)"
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
            class="col-md-6 mb-2"
            v-if="
              $page.props.auth.user.user_type_id == 1 &&
              (filters.lga != null || filters.school_type != null)
            "
          >
            <v-select
              label="school_name"
              v-model="filters.school_id"
              :options="schools"
              @change="
                getAnalytics();
                getTransferHistory();
              "
            ></v-select>
          </div>
          <div class="col-md-6">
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
                <button class="btn btn-primary">Search</button>
              </div>
            </div>
          </div>
        </div>
      </form>

      <div class="mb-3">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Transfer &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill
            ><i class="fa fa-question" aria-hidden="true"></i
          ></b-badge>
          <div
            class="btn-actions-pane-right text-capitalize actions-icon-btn"
            v-if="$page.props.auth.user.user_type_id == 3"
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
                  @click="$bvModal.show('make-transfer')"
                >
                  <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                  <span>Initiate Transfer</span>
                </button>
              </div>
            </b-dropdown>
          </div>
        </div>
        <b-popover
          :target="'subTchManager'"
          :placement="'right'"
          title="Quick Transfer"
          triggers="hover focus"
          :content="'Kindly, Transfer student from your school to another school with ease'"
        >
        </b-popover>

        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="table-responsive-sm">
                <table class="table table-hover">
                  <thead>
                    <th>#</th>
                    <th>User Details</th>
                    <th>Transfer From</th>
                    <th>Class</th>
                    <th>Session</th>
                    <th>Transfer Status</th>
                    <!-- <th>To Status</th> -->
                    <th>Action</th>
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
                                :src="user.user && user.user.image"
                                alt=""
                                class="rounded"
                              />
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
                              </div>
                              <div class="widget-subheading">
                                {{ user.user && user.user.sex }}
                                {{ user.user && user.user.religion }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ user.user && user.user.userid }}
                              </div>
                            </div>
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
                                :src="
                                  user.previous_school &&
                                  user.previous_school.school_logo
                                "
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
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
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{
                                  user.previous_school &&
                                  user.previous_school.school_code
                                }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td
                        v-if="
                          user.class_school.class_description[0]
                            .class_programme[0].classess[0].division_id === 5
                        "
                      >
                        {{
                          user.class_school &&
                          user.class_school.class_description[0]
                            .class_programme[0].classess[0].name
                        }}
                        {{
                          user.class_school &&
                          user.class_school.class_description[0].name
                        }}
                        ({{
                          user.class_school &&
                          user.class_school.class_description[0]
                            .class_programme[0].programme[0].name
                        }})
                      </td>
                      <td v-else>
                        {{
                          user.class_school &&
                          user.class_school.class_description[0]
                            .class_programme[0].classess[0].name
                        }}
                        {{
                          user.class_school &&
                          user.class_school.class_description[0].name
                        }}
                      </td>
                      <td>
                        {{
                          user.session_term &&
                          user.session_term.session.session_name
                        }}({{
                          user.session_term && user.session_term.term.term_name
                        }})
                      </td>
                      <td>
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
                      <!-- <td>
                              <span class="badge" :class="{'badge-info':user.to_status == 'pending', 'badge-danger' : user.to_status == 'declined', 'badge-success' : user.to_status == 'accept'}"  >
                                  {{user.to_status}}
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
                            <div v-if="user.from_status == 'released'">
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
                            <div v-else-if="user.from_status === 'pending'">
                              <div class="text-center font-weight-bold">
                                <span class="text-danger"
                                  >Awaiting Approval</span
                                >
                              </div>
                            </div>

                            <div
                              v-if="
                                user.from_status == 'pending' ||
                                user.from_status == 'declined'
                              "
                            >
                              <button
                                tapproveTransferype="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  getCurrentInfo(user);
                                  $bvModal.show('edit-transfer');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Edit class</span>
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
        <div class="card-footer"></div>
      </div>
    </div>
    <!-- Add student to  class -->
    <b-modal id="make-transfer" size="lg" hide-footer title="Make Transfer">
      <Transfer
        :my_modal="this.$bvModal"
        :school_id="$page.props.auth.school.id"
        @transfer-created="getTransferHistory()"
      />
    </b-modal>

    <!-- edit student to  class -->
    <b-modal id="edit-transfer" size="lg" hide-footer title="Edit Transfer">
      <EditTransfer
        :my_modal="this.$bvModal"
        :user="user_info"
        @transfer-edit="getTransferHistory()"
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
          <span v-else>No Record Found</span>
        </div>
      </div>
    </b-modal>
    <!-- END Add student to  class -->
  </div>
</template>

<script>
import Transfer from "./Transfer";
import EditTransfer from "./Edit.vue";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
import ChangeClass from "../../Core/Registration/Partials/ChangeClass.vue";
export default {
  components: {
    Transfer,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    toastr,
    ChangeClass,
    "v-select": vSelect,
    EditTransfer,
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
    filters: {
      school_category: "private",
    },
    session_term: {},
    lgas: {},
    school_adm_cat: {},
    school_type: {},
    localGovt: {},
  }),
  methods: {
    getTransferHistory() {
      var school_id =
        this.filters.school_id && this.filters.school_id.id > 0
          ? this.filters.school_id.id
          : this.$page.props.auth.school.id;
      // console.log('my ',this.filters);
      if (school_id > 0) {
        this.loading = true;

        let url = this.route("transfer.inward_history", {
          school_id: school_id,
        });
        axios
          .post(url, this.filters)
          .then((res) => {
            this.quickTransfer = res.data.data;
            this.loading = false;
          })
          .catch((err) => {
            this.loading = false;
            toastr.error("Unable to create student");
          })
          .finally(() => {
            this.loading = false;
          });
      }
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
          let url = this.route("quick_transfer.declineTransfer", {
            id: data.id,
          });
          axios
            .post(url)
            .then((res) => {
              this.loading = false;
              this.getQuickTransferHistory();
              toastr.success("Transfer Record deleted Successfully");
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
      if (filters != null) filters.school_type = filters.school_type_id;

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
    this.getTransferHistory();
    this.getSessionTerm();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
    this.fetchMoestLgas();
  },
};
</script>

<style></style>
