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
                    <div class="table-responsive" v-if="classes_details.data.length">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                <th width="5%">#</th>
                                <th >Classes</th>
                                <th class="text-center">Avg. Age</th>
                                <th class="text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- <tr> -->
                                <tr v-for="(dt, index) in classes_details.data" :key="index">
                                    <td class="text-muted">{{ index+1 }}</td>
                                    <td>
                                        {{dt.details.name}}
                                    </td>
                                    <td class="text-center">
                                        <!-- <span style="cursor: pointer" class="text-primary font-weight-bold">3</span> -->
                                        <!-- data.details['total_female']? data.details['total_female'].toLocaleString():'-' -->
                                        <span style="cursor: pointer" class="text-primary font-weight-bold">{{dt.details.av_age?dt.details.av_age:'-'}}</span>
                                    </td>
                                    <td class="text-center">
                                        <span 
                                        
                                        style="cursor: pointer" 
                                        @click="
                                        setCurrent(dt.details)
                                        $bvModal.show('student_breakdown')
                                        " 
                                        class="text-info font-weight-bold">
                                            {{ dt.details.total?dt.details.total.toLocaleString():'-'}}
                                        </span>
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
                <!-- <pagination
                    :links="classes_details.links"
                    v-on:fetchDataFrom="getNextPage($event)"
                ></pagination> -->
              </div>
            </div>
          </div>
        </div>
      </transition>

      <b-modal id="student_breakdown" size="lg" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize"> Total {{currentData.gender}} Learners in {{currentBrkDwn.school_name}}.</b>
          <b>( Class: {{currentClass.name}} )</b>
        </template>
        <studentBreakdownPerClass :gender="gender" :session="session" :sch_category="sch_category" 
        :lga_id="lga_id" :currentData="currentData" :currentBrkDwn="currentBrkDwn" :currentClass="currentClass" />
      </b-modal>
    </div>
  </template>

  <script>
  import studentBreakdownPerClass from './studentBreakdownPerClass'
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
    props: ['lga_id', 'sch_category', 'session', 'gender', 'currentData', 'currentBrkDwn'],
    components: {
      Pagination,
      "font-awesome-icon": FontAwesomeIcon,
      "v-select": vSelect,
      VueElementLoading,
      studentBreakdownPerClass
    },
    data() {
      return {
        classes_details: {data: []},
        loading: false,
        dataForPost:{},
        currentClass:''
      };
    },
    methods: {
        closeMe() {
            this.$bvModal.hide("student_breakdown");
        },
        getClassDetails(filters=null, url = false) {
            this.loading = true;
            this.dataForPost = {
                lga_id:this.lga_id,
                sch_category:this.sch_category,
                session:this.session,
                gender:this.gender,
                school_id:this.currentBrkDwn.id
            }
            let uri = url ? url : this.route("datacollection.admin.student.school.class_breakdown");
            axios
                .post(uri, this.dataForPost)
                .then((res) => {
                    this.classes_details = res.data;
                })
                .catch((err) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        setCurrent(data) {
            this.currentClass = data;
            // console.log(this.currentClass)
        },
        getNextPage(k) {
            this.getClassDetails(this.classes_details, k);
        },
    },
    computed: {},
    mounted() {
      this.getClassDetails();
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
  