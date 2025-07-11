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
                                <th v-if="currentData.type == 'average'" width="5%" class="text-center">Avg. Age</th>
                                <th v-else width="5%" class="text-center">Total</th>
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
                                    <td class="text-center" @click="setCurrent(dt)" v-if="currentData.type == 'average'">
                                        <span style="cursor: pointer" class="text-primary font-weight-bold">{{dt.av_age}}</span>
                                    </td>
                                    <td class="text-center" v-else>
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

      <b-modal id="learner-breakdown" size="lg" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize">{{currentData.type}}</b> Learners in <b>{{currentBrkDwn.school_name}}</b>
          for <b>{{currentData.classDetails.name}}</b> class
        </template>
        <LearnersBreakdown :currentBreakDown="currentBrkDwn" :currentData="currentData" />
      </b-modal>
    </div>
  </template>

  <script>
    import LearnersBreakdown from './LearnersBreakdown'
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
    props: ['currentData'],
    components: {
      Pagination,
      "font-awesome-icon": FontAwesomeIcon,
      "v-select": vSelect,
      VueElementLoading,
      LearnersBreakdown
    },
    data() {
      return {
        schools: {data: []},
        loading: false,
        currentBrkDwn: {}
      };
    },
    methods: {
        closeMe() {
            this.$bvModal.hide("school-breakdown");
        },
        getPaginatedSchools(filters=null, url = false) {
            this.loading = true;
            let uri = url ? url : this.route("datacollection.admin.student.school.breakdown");
            axios
                .post(uri, this.currentData)
                .then((res) => {
                    this.schools = res.data;
                })
                .catch((err) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        setCurrent(data) {
            this.currentBrkDwn = data;
            this.$bvModal.show('learner-breakdown')
        },
        getNextPage(k) {
            this.getPaginatedSchools(this.currentData, k);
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
  