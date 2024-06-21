<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Initiate Transfer &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Initiate Transfer"
                  triggers="hover focus"
                  :content="'Kindly, Transfer pick staff to transfer from a school to another school with ease'">
        </b-popover>
        
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
              />
              <!-- table -->
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Staff Type Filter</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.user_type"
                        @change="getPaginatedTeachers(filters)"
                      >
                        <option value="">--select--</option>
                        <option value="non_teaching">Non teaching</option>
                        <option value="teaching">Teaching</option>
                      </select>
                    </div>
                  </div>           
                  <div class="col-md-4 mb-2"
                    v-if="$page.props.auth.user.user_type_id == 1"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School LGA</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.lga"
                        @change="
                          getSchool(filters);
                          getPaginatedTeachers(filters);
                        "
                      >
                        <option value="">--Choose LGA--</option>
                        <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                          {{ lga.lganame }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4 mb-2"
                    v-if="$page.props.auth.user.user_type_id == 1"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School type</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.school_type"
                        @change="
                          getSchool(filters);
                          getPaginatedTeachers(filters);
                        "
                      >
                        <option value="">--Choose LGA--</option>
                        <option
                          v-for="sch_t in school_type"
                          :value="sch_t.id"
                          :key="sch_t.id"
                        >
                          {{ sch_t.type }}
                        </option>
                      </select>
                    </div>
                  </div>      
                </div>
                <div class="row mb-3">
                  <div class="col-md-4 mb-2"
                    v-if="$page.props.auth.user.user_type_id == 1"
                  >
                    <v-select
                      label="school_name"
                      v-model="filters.school_id"
                      :options="schools"
                      @input="getPaginatedTeachers(filters)"
                    ></v-select>
                  </div>
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Search by name</span>
                      </div>
                      <input
                        type="text"
                        name=""
                        id=""
                        class="form-control"
                        v-model="filters.search"
                        @input="getPaginatedTeachers(filters)"
                      />
                    </div>
                  </div>
                </div>
              </div>
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm" v-if="teachers.data.length">
                  <table
                    class="
                      table table-sm table-striped table-bordered table-hover
                    "
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Basic Info</th>
                        <th width="45%">School</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(tch, index) in teachers.data" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="tch.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    tch.lname +
                                    " " +
                                    tch.fname +
                                    " " +
                                    tch.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.email }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.phone }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ tch.userid }}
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
                                  :src="tch.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ tch.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.lganame + " LGA" }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.school_type }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ tch.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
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
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="$bvModal.show('make-transfer');staff_no=tch.userid"
                                  >
                                    <i
                                      class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                    ></i>
                                    <span>Initiate Transfer</span>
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
              <pagination :links="teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Transfer TEACHER  Modal -->
    <b-modal id="make-transfer" size="lg" hide-footer title="Initiate Transfer">
      <Transfer :my_modal="this.$bvModal" :staff_no="staff_no" @transfer-created="getPaginatedTeachers()"/>
    </b-modal>
    <!-- END Transfer TEACHER  Modal -->
  </div>
</template>

<script>
import Transfer from './Transfer';
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import vSelect from "vue-select";
import Pagination from "@/Layout/Components/Pagination"
export default {
    components : {
        Transfer,
        toastr,
        Pagination,
         "font-awesome-icon": FontAwesomeIcon,
         "v-select": vSelect,
         VueElementLoading,
    },
    data: () => ({
    heading: "STAFF TRANSFER",
    subheading: "Transfer Staff to other schools",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    quickTransfer: {data:[]},
    currentTab: 'tab1',
    my_modal: Object,

      current_users: null,
      teachers: { data: [] },
      user_types: {},
      school_type: {},
      schools: [],
      current: {},
      filters: {},
      edit_teacher: {},
      loading: false,
      sch_n: "",
      password: "",
      sts: false,
      lgas: "",
      staff_no:"",
      counts: {},
      teacher_analytics: {},
    
  }),
  methods: {
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    closeMe() {
      this.$bvModal.hide("make-transfer");
    },
    getPaginatedTeachers(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.users.teachers.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.teachers = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    TeacherAnalyticData(filters=null,  url = false){
      this.loading = true;
      let uri = url ? url : this.route("core.users.teachers.teachers-analytics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.teacher_analytics = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrent(data) {
      this.edit_teacher = data;
    },
    getUserType() {
      this.loading = true;
      axios
        .get(route("core.users.get_user_type"))
        .then((res) => {
          this.user_types = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    TeachersAnalytics(data) {
      this.sch_n = data.name;
      this.filters.school_id = data.id;
      this.sts = true;
      this.getPaginatedTeachers(this.filters);
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    reset() {
      this.filters.school_id = null;
      this.sts = false;
      this.getPaginatedTeachers(this.filters);
    },
    getSchool(filters = null) {
      this.loading = true;
      let uri = this.route("staff_transfer.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
          window.stop();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginatedTeachers(this.filters, k);
    },


  },
  mounted() {
    this.getSchoolType();
    this.getUserType();
    this.getPaginatedTeachers();
    this.fetchMoestLgas();
    this.TeacherAnalyticData()
  },
}
</script>

<style>

</style>