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
                  
                <div class="table-responsive-sm" v-if="learners.data && learners.data.length">
                  <table class="table table-bordered table-sm table-striped table-hover">
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Basic Info</th>
                        <th v-if="currentData.type == 'average'" width="5%" class="text-center">Age</th>
                        <th class="text-center" width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(stu, index) in learners.data" :key="index">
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
                        <td v-if="currentData.type == 'average'" width="5%" class="text-center">
                            <span class="text-primary font-weight-bold">
                                {{stu.age}}
                            </span>
                        </td>
                        <td class="text-center">
                            <a target="_blank" :href="profileLink(stu.user_id)" class="btn btn-success btn-sm">VIEW</a>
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
                    :links="learners.links"
                    v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
              </div>
            </div>
          </div>
        </div>
      </transition>

      <!-- <b-modal id="learner-breakdown" size="lg" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize">{{currentData.type}}</b> Learners in <b>{{currentBrkDwn.school_name}}</b>
          for <b>{{currentData.classDetails.name}}</b> class
        </template>
        <SchoolBreakDown :my_modal="this.$bvModal" :currentData="currentData" />
      </b-modal> -->
    </div>
  </template>

  <script>
//   import studentBreakdownPerClass from './studentBreakdownPerClass'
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
    props: ['lga_id', 'sch_category', 'session', 'gender', 'currentData', 'currentBrkDwn','currentClass'],
    components: {
      Pagination,
      "font-awesome-icon": FontAwesomeIcon,
      "v-select": vSelect,
      VueElementLoading,
    //   studentBreakdownPerClass
    },
    data() {
      return {
        student_details: {data: []},
        loading: false,
        // currentBrkDwn: {},
        dataForPost:{},
        learners:{}
      };
    },
    methods: {
        closeMe() {
            this.$bvModal.hide("student_breakdown");
        },
        getStudentDetails(filters=null, url = false) {
          // return console.log('calling')
            this.loading = true;
            this.dataForPost = {
                lga_id:this.lga_id,
                sch_category:this.sch_category,
                session:this.session,
                gender:this.gender,
                school_id:this.currentBrkDwn.id,
                class_id:this.currentClass.class_id
            }
            let uri = url ? url : this.route("datacollection.admin.student.school.student_per_class_breakdown");
            axios
                .post(uri, this.dataForPost)
                .then((res) => {
                    this.learners = res.data;
                })
                .catch((err) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        setCurrent(data) {
            
        },
        getNextPage(k) {
            this.getStudentDetails(this.dataForPost, k);
        },
        profileLink(id) {
            let profile_link = this.route("profile", { user_id: id });
            return profile_link;
        },
    },
    computed: {},
    mounted() {
      this.getStudentDetails();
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
  