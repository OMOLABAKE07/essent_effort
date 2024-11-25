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
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                BECE Result Manager
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter by gender</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.sex"
                      @change="getPaginatedStudents(filters)"
                    >
                      <option value="">--select--</option>

                      <option value="male">Male</option>
                      <option value="female">Female</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter by Name</span>
                    </div>
                    <input
                      type="text"
                      name=""
                      id=""
                      class="form-control"
                      v-model="filters.search"
                      @input="
                        filters;
                        getPaginatedStudents(filters);
                      "
                    />
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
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
                        getPaginatedStudents(filters);
                      "
                    >
                      <option value="">--Choose LGA--</option>
                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                        {{ lga.lganame }}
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
                      <span class="input-group-text">School category</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.categories"
                      @change="
                        getSchool(filters);
                        getPaginatedStudents(filters);
                      "
                    >
                      <option value="">--Choose--</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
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
                        getPaginatedStudents(filters);
                        getSchool(filters);
                      "
                    >
                      <option value="">--Choose--</option>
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
                <div
                  class="col-md-3 mb-2"
                  v-if="
                    $page.props.auth.user.user_type_id == 1 &&
                    (filters.categories != null ||
                      filters.lga != null ||
                      filters.school_type != null)
                  "
                >
                  <v-select
                    label="school_name"
                    v-model="filters.school_id"
                    :options="schools"
                    @input="showSchoolInfo()"
                  ></v-select>
                </div>
              </div>

              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm" v-if="students.data.length">
                  <table class="table table-sm table-striped table-hover">
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Basic Info</th>
                        <th width="45%">School</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(stu, index) in students.data" :key="index">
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
                                  {{ stu.gender }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ stu.applicant_number }}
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
                                  :src="stu.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ stu.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ stu.lganame + " LGA" }}
                                </div>
                                <div class="widget-subheading">
                                  {{ stu.type }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ stu.school_code }}
                                </div>
                              </div>
                            </div>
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
                              <!-- <div>
                                    <a class="dropdown-item" target="blank" :href="'/admission/admin/bece/view_dossier/verify_dossier/'+stu.applicant_number">
                                        <i class="dropdown-icon lnr-inbox"></i>
                                        View/Print Dossier
                                    </a>
                                </div> -->
                              <div v-if="ministry_staff">
                                <a
                                  class="dropdown-item"
                                  target="blank"
                                  :href="
                                    '/admission/admin/bece/view_dossier/verify_certificate/' +
                                    stu.applicant_number
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  View/Print Certificate
                                </a>
                              </div>
                              <div></div>
                              <div></div>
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
                :links="students.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
  
  <script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
//   import ChangeImage from "../../../Auth/Profile/ChangeImage";
import vSelect from "vue-select";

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
    VueElementLoading,
    "v-select": vSelect,
  },
  data() {
    return {
      heading: "Print Bece Certificate",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      students: { data: [] },
      user_types: {},
      current: {},
      filters: {},
      loading: false,
      sts: false,
      sch_n: "",
      lgas: "",
      password: "",
      counts: {},
      school_type: [],
      schools: [],
      ministry_staff: "",
      student_analytics: [],
    };
  },
  methods: {
    // method to get all students registered for bece
    getPaginatedStudents(fil = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("admission.admin.bece.view_dossier.paginated_students");
      axios
        .post(uri, { filters: fil })
        .then((res) => {
          this.students = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginatedStudents(this.filters, k);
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
          this.school_type = res.data.data.filter((el) => {
            if (el.id != 1 && el.id != 3) {
              return true;
            }
          });
        })
        .catch((err) => {});
    },

    getSchool(filters = null) {
      this.loading = true;
      let uri = this.route("admission.admin.bece.view_dossier.get_schools");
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
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    showSchoolInfo() {
      this.getPaginatedStudents(this.filters);
    },
  },
  computed: {},
  mounted() {
    this.getUserType();
    this.getPaginatedStudents();
    this.fetchMoestLgas();
    this.getSchoolType();
    this.ministry_staff = this.$page.props.auth.user.user_type_id == 1;
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
  
  <style></style>
  