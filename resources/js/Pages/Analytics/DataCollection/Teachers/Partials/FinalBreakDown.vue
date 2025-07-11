<template>
    <div>
      <transition name="fade" mode="out-in">
        <div class="row">
          <div class="col-sm-12">
            <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
            />
            <div class="mb-3 card">
              <div class="card-body">
                <div>
                    <div class="table-responsive-sm" v-if="subject_taught_table ? teachers: teachers.data.length">
                  <table class="table table-bordered table-sm table-striped table-hover">
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Basic Info</th>
                        <th class="text-center" width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(stu, index) in subject_taught_table ? teachers : teachers.data" :key="index">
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
                                  {{ stu.sex }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">{{ stu.userid }}</div>
                              </div>
                            </div>
                          </div>
                        </td>
                        
                        <td class="text-center">
                            <a target="_blank" :href="profileLink(stu.id)" class="btn btn-success btn-sm">VIEW</a>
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
    props: ['currentBrkDwn', 'filterType', 'subject_taught_table'],
    components: {
      Pagination,
      "font-awesome-icon": FontAwesomeIcon,
      "v-select": vSelect,
      VueElementLoading,
    },
    data() {
      return {
        loading: false,
        teachers: {data: []}
      };
    },
    methods: {
        closeMe() {
            this.$bvModal.hide("learner-breakdown");
        },
        getPaginatedTechers(url = false) {
            this.loading = true;
            let payload={
                schid:this.currentBrkDwn.id,
                type: this.filterType.name,
                data_id: this.filterType.data_id,
                session_term_id: this.currentBrkDwn.session_term_id,subject_id:this.currentBrkDwn.subject_id,
            }
            let custom_url=this.subject_taught_table==true ? this.route("datacollection.admin.teachers.get_teacher_breakdown2") : this.route("datacollection.admin.teachers.get_teacher_breakdown");
            let uri = url ? url : custom_url;
            axios
                .post(uri, payload)
                .then((res) => {
                    this.teachers = res.data;
                })
                .catch((err) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        setCurrent(data) {
            this.currentBrkDwn = data;
        },
        getNextPage(k) {
            this.getPaginatedTechers(k);
        },
        profileLink(id) {
            let profile_link = this.route("profile", { user_id: id });
            return profile_link;
        },
    },
    computed: {},
    mounted() {
      this.getPaginatedTechers();
    },
  };
  </script>
  
  <style scoped>
    .text-info {
      color: #023cc1 !important;
    }
    .text-primary {
      color: #0a160b !important;
    }
  </style>
  