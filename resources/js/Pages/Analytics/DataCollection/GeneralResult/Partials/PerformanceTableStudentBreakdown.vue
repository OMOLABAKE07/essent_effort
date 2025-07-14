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
                  <div class="mb-3">
                    <button class="btn btn-alternate float-right mb-3 px-5" @click="exportReport">Export (.Xls)</button>
                  </div>
                  <div>
                      <div class="table-responsive scroll-area-lg" v-if="students_breakdown.data.length">
                          <table class="table table-bordered table-striped table-hover">
                              <thead>
                                  <tr>
                                    <th width="5%">#</th>
                                    <th width="30%">Student Info</th>
                                    <th width="50%">School Details</th>
                                    <th  width="10%" class="text-center">Avg. Score</th>
                                    <th  width="5%" class="text-center">Action</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <tr v-for="(dt, index) in students_breakdown.data" :key="index">
                                      <td class="text-muted">{{ index + 1 }}</td>
                                      <td>
                                          <div class="widget-content p-0">
                                              <div class="widget-content-wrapper">
                                                  <div class="widget-content-left mr-3">
                                                      <img width="42" height="50" :src="dt.image" class="rounded"/>
                                                  </div>
                                                  <div class="widget-content-left">
                                                      <div class="widget-heading">
                                                          {{ dt.lname }} {{ dt.fname }} {{ dt.mname }}
                                                      </div>
                                                      <div class="widget-subheading" v-if="dt.userid">
                                                        <div class="badge badge-danger">
                                                          {{ dt.userid }}
                                                        </div>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </td>
                                      <td>
                                          <div class="widget-content p-0">
                                              <div class="widget-content-wrapper">
                                                  <div class="widget-content-left mr-3">
                                                      <img width="42" height="50" :src="dt.school_logo" class="rounded"/>
                                                  </div>
                                                  <div class="widget-content-left">
                                                      <div class="widget-heading">
                                                          {{ dt.school_name }}
                                                      </div>
                                                      <div class="widget-subheading">
                                                          {{ dt.school_category }}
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
                                          <span class="text-info font-weight-bold">
                                              {{dt.student_average ? dt.student_average : dt.all_term_average}}
                                          </span>
                                      </td>
                                      <td class="text-center">
                                        <a target="_blank" :href="profileLink(dt.id)" class="btn btn-success btn-sm">VIEW</a>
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
                      :links="students_breakdown.links"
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
        
  import VueElementLoading from "vue-element-loading";
  import Pagination from "@/Layout/Components/Pagination";
  
  import toastr from "toastr"
  export default {
    props:['my_modal', 'filters'],
    components: {
      VueElementLoading,Pagination
    },
    data() {
      return {
        loading: false,
        students_breakdown:{data:[]},
      };
    },
    methods: {
      fetchStudentsBreakdown(url = false, filters=null) {
        // return console.log(this.data);
        this.loading=true;
        let uri = url ? url : route("datacollection.admin.result.performance_table.student_breakdown");
        axios.post(uri, {filters: this.filters})
        .then(res => {
          this.students_breakdown=res.data;
        }).catch(er => {
            console.log(er.response.data.message)
        }).finally(() => {
            this.loading=false;
        })
      },
      getNextPage(k) {
        this.fetchStudentsBreakdown(k, this.filters);
      },
      profileLink(id) {
        let profile_link = this.route("profile", { user_id: id });
        return profile_link;
      },
      exportReport() {
        this.loading = true
        axios({
              url: route('datacollection.admin.result.performance_table.student_breakdown.export'),
              method: 'post',
              data: {data: this.students_breakdown.data, filters: this.filters},
              responseType: 'blob',
          }).then((response) => {
                var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                var fileLink = document.createElement('a');

                fileLink.href = fileURL;
                fileLink.setAttribute('download', `${this.filters.className}_${this.filters.gender}_${this.filters.type}_${this.filters.lganame}.xlsx`);
                document.body.appendChild(fileLink);

                fileLink.click();
          })
          .finally(() => this.loading = false);
      }
    },
    mounted() {
      this.fetchStudentsBreakdown()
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