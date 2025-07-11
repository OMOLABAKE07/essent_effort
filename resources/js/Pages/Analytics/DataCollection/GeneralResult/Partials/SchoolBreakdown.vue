<template>
    <div class="card">
     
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
                      <div class="table-responsive" v-if="schools_breakdown.data.length">
                          <table class="table table-bordered table-striped table-hover">
                              <thead>
                                  <tr>
                                  <th width="5%">#</th>
                                  <th width="40%">School Details</th>
                                  <th  width="5%" class="text-center">Total</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <tr v-for="(dt, index) in schools_breakdown.data" :key="index">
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
                                                          {{ dt.school_type }} ({{ dt.school_category }})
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
                                          <span style="cursor: pointer" @click="setCurrent(dt)" class="text-info font-weight-bold">
                                              {{dt.total}}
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
                      :links="schools_breakdown.links"
                      v-on:fetchDataFrom="getNextPage($event)"
                  ></pagination>
                </div>
              </div>
            </div>
          </div>
        </transition>
  
  
      <b-modal id="teacher_breakdown" size="lg" hide-footer :title="` ${modal_name}  Breakdown`">
        <!-- <FinalBreakDown :subject_taught_table="subject_taught_table" :my_modal="this.$bvModal" :currentBrkDwn="currentBrkDwn" :filterType="filterType"   /> -->
      </b-modal>
    </div>
  </template>
      
  <script>
        
  import VueElementLoading from "vue-element-loading";
//   import FinalBreakDown from "./FinalBreakDown.vue"
  import Pagination from "@/Layout/Components/Pagination";
  
  import toastr from "toastr"
  export default {
    props:['my_modal', 'data', 'modal_name', 'subject_taught_table'],
    components: {
    //   VueElementLoading,FinalBreakDown,Pagination
    },
    data() {
      return {
        loading: false,
        current:{},
        schools_breakdown:{data:[]},
        currentBrkDwn:{},
        filterType:{},
      };
    },
    methods: {
      fetchSchool(url = false) {
        // return console.log(this.data);
        this.loading=true;
        let uri = url ? url : route("datacollection.admin.teachers.get_teacher_school_breakdown");
        axios.post(uri, { 
          session_term_id: this.data.session_term_id,
          subject_id:this.data.subject_id,
          lga_id: this.data.lga_id,
          type: this.data.type,
          sType: this.data.stype,
          data_id: this.data.id,
          only_subject: this.data.only_subject
        })
        .then(res => {
          this.loading=false;
          this.schools_breakdown=res.data;
        }).catch(er => {
          toastr.error(er.response.data.message)
        }).finally(() => {
        this.loading=false;
  
        })
      },
      setCurrent(d) {
        this.currentBrkDwn = d;
        this.currentBrkDwn.session_term_id=this.data.session_term_id
        this.currentBrkDwn.subject_id=this.data.subject_id
        this.filterType.name = this.data.type;
        this.filterType.data_id = this.data.id;
        this.filterType.only_subject = this.data.only_subject;
        this.$bvModal.show('teacher_breakdown')
      },
      getNextPage(k) {
        this.fetchSchool(k);
      },
    },
    mounted() {
      this.fetchSchool()
    },
  };
  </script>
      
<style>
  #chart-select {
    width: 38% !important;
    margin-left: 20%;
    display: inline;
  }
</style>