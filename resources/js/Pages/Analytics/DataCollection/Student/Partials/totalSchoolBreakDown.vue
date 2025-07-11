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
                    <div class="table-responsive" v-if="schools.data.length">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                <th width="5%">#</th>
                                <th width="40%">School Details</th>
                                <th width="5%" class="text-center">Avg. Age</th>
                                <th width="5%" class="text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(dt, index) in schools.data" :key="index">
                                    <td class="text-muted">{{ index + 1 }}</td>
                                    <td>
                                        <div class="widget-content p-0">
                                            <div class="widget-content-wrapper">
                                                <div class="widget-content-left mr-3">
                                                    <img width="42" height="50" :src="dt.school_logo" class="rounded"/>
                                                </div>
                                                <div class="widget-content-left">
                                                    <div class="widget-heading">
                                                        {{ dt.school_name }} {{ dt.lganame }}
                                                    </div>
                                                    <div class="widget-subheading">
                                                        {{ dt.type }} ({{ dt.school_category }})
                                                    </div>
                                                </div>
                                                <div class="widget-content-right">
                                                    <div class="badge badge-danger" v-if="dt.school_code">
                                                        {{ dt.school_code }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span style="cursor: pointer" class="text-primary font-weight-bold">{{dt.av_age}}</span>
                                    </td>
                                    <td class="text-center">
                                        <span style="cursor: pointer" @click="setCurrent(dt)" class="text-info font-weight-bold">
                                            {{dt.TOTAL}}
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
                <pagination
                    :links="schools.links"
                    v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
              </div>
            </div>
          </div>
        </div>
      </transition>

      <b-modal id="learner-class-breakdown" size="lg" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize"> Total {{currentData.gender}} Learners in {{currentBrkDwn.school_name}}.</b>
          <b>( {{currentData.data.lg_name}} LGA )</b>
        </template>
        <LearnersClassBreakdown :gender="gender" :session="session" 
        :sch_category="sch_category" :lga_id="lga_id" :currentData="currentData" :currentBrkDwn="currentBrkDwn" />
      </b-modal>
    </div>
  </template>

  <script>
  import LearnersClassBreakdown from './LearnersClassBreakdown'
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
    props: ['lga_id', 'sch_category', 'session', 'gender', 'currentData'],
    components: {
      Pagination,
      "font-awesome-icon": FontAwesomeIcon,
      "v-select": vSelect,
      VueElementLoading,
      LearnersClassBreakdown
    },
    data() {
      return {
        schools: {data: []},
        loading: false,
        currentBrkDwn: {},
        dataForPost:{}
      };
    },
    methods: {
        closeMe() {
          this.$bvModal.hide("total-school-breakdown");
        },
        getPaginatedSchools(filters=null, url = false) {
            this.loading = true;
            this.dataForPost = {
                lga_id:this.lga_id,
                sch_category:this.sch_category,
                session:this.session,
                gender:this.gender
            }
            let uri = url ? url : this.route("datacollection.admin.student.school.total_breakdown");
            axios
                .post(uri, this.dataForPost)
                .then((res) => {
                    this.schools = res.data;
                    // console.log(this.schools)
                })
                .catch((err) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        setCurrent(data) {
          this.currentBrkDwn = data;
          this.$bvModal.show('learner-class-breakdown')
        },
        getNextPage(k) {
          this.getPaginatedSchools(this.dataForPost, k);
        },
    },
    computed: {},
    mounted() {
      this.getPaginatedSchools();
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
  