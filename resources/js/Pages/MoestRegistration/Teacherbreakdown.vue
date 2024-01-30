<template>
    <div>
      <transition name="fade" mode="out-in">
        <div class="row">
          <div class="col-sm-12">
            <div class="mb-3 card">
              <div class="card-body">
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
                          <th>Basic Info</th>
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
                            <a target="_blank" :href="profileLink(tch.user_id)" 
                            class="btn btn-success btn-sm">VIEW</a>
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
                  :links="teachers.links"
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
  import { library } from "@fortawesome/fontawesome-svg-core";
  import Pagination from "@/Layout/Components/Pagination";
  import VueElementLoading from "vue-element-loading";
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
    props: ['filter'],
    components: {
      Pagination,
      "font-awesome-icon": FontAwesomeIcon,
      "v-select": vSelect,
      VueElementLoading,
    },
    data() {
      return {
        heading: "Teacher's Manager",
        subheading: ".",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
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
        counts: {},
        teacher_analytics: {},
      };
    },
    methods: {
      closeMe() {
        this.$bvModal.hide("show-teacher");
      },
      getPaginatedTeachers(filters = null, url = false) {
        this.loading = true;
        let uri = url ? url : this.route("core.users.teachers.paginated");
        axios
          .post(uri, { filters: this.filter })
          .then((res) => {
            this.teachers = res.data.data;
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
      showSch(data) {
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
      doLoginAs(rec) {
        this.$swal({
          icon: "info",
          title: "Login As " + rec.lname,
          text: "Are you sure you want to perform this operation?",
          showCancelButton: true,
          confirmButtonText: "Yes Continue!",
          cancelButtonText: "No, Exit!",
          cancelButtonColor: "#d92550",
          showCloseButton: true,
        }).then((result) => {
          if (result.value) {
            // this.$swal("Info", "Cannot delete question.", "info");
            this.$inertia.visit(route("dologin"), {
              method: "post",
              data: { id: rec.user_id },
              onFinish: (page) => {
                location.reload();
              },
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
          }
        });
      },
      resetPassword(rec) {
        this.$swal({
          icon: "info",
          title: "Reset " + rec.lname + "'s Password",
          text: "Are you sure you want to perform this operation?",
          showCancelButton: true,
          confirmButtonText: "Yes Continue!",
          cancelButtonText: "No, Exit!",
          cancelButtonColor: "#d92550",
          showCloseButton: true,
        }).then((result) => {
          if (result.value) {
            // this.$swal("Info", "Cannot delete question.", "info");
            axios({
              url: route("reset_password"),
              method: "post",
              data: { id: rec.user_id },
            })
              .then((res) => {
                toastr.success("Password Updated Succesfully", "success");
              })
              .catch((err) => {});
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
          }
        });
      },
  
      getSchool(filters = null) {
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
      getAnalytics(filters = null) {
        this.analytics_loading = true;
        axios
          .post(this.route("core.users.teachers.analytics"), { filters: filters })
          .then((res) => {
            this.teacher_analytics = res.data.data;
          })
          .catch((err) => {
            // this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => {
            this.loading = false;
            this.analytics_loading = false;
          });
      },
      profileLink(id) {
        let profile_link = this.route("profile", { user_id: id });
        return profile_link;
      },
      getNextPage(k) {
        this.getPaginatedTeachers(this.filters, k);
      },
      purgeTeacher(user_id) {
        this.$swal({
          icon: "warning",
          title: "Remove Teacher Record",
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
            axios({
              method: "post",
              url: this.route("core.users.teachers.purge"),
              data: { user_id: user_id },
            })
              .then((res) => {
                toastr.success("Operation Successful", "success");
                this.loading = false;
                this.getPaginatedTeachers(this.filters);
              })
              .catch((err) => {
                this.loading = false;
                toastr.error("Error Deleting Teacher", "error");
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
  
      excelExport(filters) {
        this.loading = true;
        axios
          .get(
            this.route("core.users.teachers.export_to_excel", {
              filters: filters,
            }),
            {
              headers: {
                "Content-Disposition": "attachment; filename=template.xlsx",
                "Content-Type":
                  "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
              },
              responseType: "arraybuffer",
            }
          )
          .then((response) => {
            const url = window.URL.createObjectURL(new Blob([response.data]));
            const link = document.createElement("a");
            link.href = url;
            link.setAttribute("download", "Teachers_List" + ".xlsx");
            document.body.appendChild(link);
            link.click();
          })
          .catch((err) => {
            // console.log(err);
            this.loading = false;
          })
          .finally(() => {
            this.loading = false;
          });
      },
    },
    computed: {},
    mounted() {
      this.getPaginatedTeachers();
    },
    layout: (h, page) => h(Main, [page]),
  };
  </script>
  
  <style></style>
  