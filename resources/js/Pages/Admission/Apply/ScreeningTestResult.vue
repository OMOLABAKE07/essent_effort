<template>
  <section id="services" class="section">
        <div class="container" id="app">
          <div class="row align-items-center">
              <div class="col-sm-2">
                <img src="/images/Ogun-State-logo.png" height="150" width="150" />
              </div>
              <div class="col-sm-9 text-center">
                <h3>Ogun State Ministry of Education, Science and Technology</h3>
                <h4>{{ data[0].admission.session.session_name }} Screening Test Results</h4>
                 <h5>{{school.school_name}} (Cut-Off Mark:- {{school.cutoff}})</h5>
              </div>
          </div> 
        <hr />
      <h4>Result Analytics</h4>
      <div class="row my-3">
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Total Applied</span>
                  <span class="widget-numbers text-dark">
                    {{ analytics.tot_apply.toLocaleString() }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Male. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ analytics.tot_apply_male.toLocaleString() }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Female. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ analytics.tot_apply_female.toLocaleString() }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Choice One</span>
                  <span class="widget-numbers text-dark">
                    {{ analytics.tot_admitted_without_change.toLocaleString() }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Male. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_without_change_male.toLocaleString()
                      }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Female. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_without_change_female.toLocaleString()
                      }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Change School</span>
                  <span class="widget-numbers text-dark">
                    {{ analytics.tot_admitted_by_change.toLocaleString() }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Male. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_by_change_male.toLocaleString()
                      }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Female. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_by_change_female.toLocaleString()
                      }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Cutoff Mark</span>
                  <span class="widget-numbers text-dark">
                    {{ school.cutoff }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Quota. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ analytics.tot_quota.toLocaleString() }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Admitted. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ analytics.tot_admitted.toLocaleString() }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <hr />
            <div class="row">
                <div class="col-sm-12" v-if="data">
                    <div class="table-responsive-sm">
                        <table class="table table-borderd">
                            <thead>
                                   <tr>
                                        <th>#</th>
                                        <th>Form No.</th>
                                        <th>Full Name</th>
                                        <th>Sex</th>
                                        <th>Score</th>
                                        <th>Remark</th>
                                        <th>Action</th>
                                    </tr>
                            
                            </thead>
                            <tbody>
                                <tr v-for="(stu, index) in data" :key="index">
                                    <td>{{ index +1 }}</td>
                                    <td>{{stu.form_number}}</td>
                                    <td>{{stu.lname}} {{stu.fname}} {{stu.mname}}</td>
                                    <td>{{stu.sex}}</td>
                                    <td>{{stu.ce_score}}</td>
                                    <td>
                                        <span  class="text-success" v-if="stu.ce_score >= school.cutoff"> Recommended </span>
                                        <span  class="text-warning"  v-else-if="stu.ce_score <= school.cutoff && stu.ce_score >= stu.admission.cut_off">Recommended</span>
                                        <span  class="text-danger"  v-else-if="stu.ce_score < school.cutoff">
                                          Not Recommended </br>
                                          <i v-if="stu.ce_score < stu.admission.cut_off"> 
                                            (Below Minimum Score) </i> 
                                        </span>
                                    </td>
                                    <td>
                                        <button v-if="stu.ce_score >= school.cutoff" class="btn btn-sm btn-success" @click="$bvModal.show('instruction')">Admission Letter</button> 
                                        <button class="btn btn-sm btn-warning"  v-if="stu.ce_score >= stu.admission.cut_off &&  stu.ce_score <= school.cutoff" @click="$bvModal.show('instruction')">Change School</button>
                                        <p   v-if="stu.ce_score < stu.admission.cut_off " style="color:red">Not Admitted</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12">
                    <div class="text-right">
                        <inertia-link :href="'/apply'" class="btn btn-primary">
                            << Back
                        </inertia-link>
                    </div>
                </div>
            </div>

         </div>
            <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Change School</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                          
                            <p>
                                I write to inform you that your score in the Screening Test into Ogun State Flagship Schools is below the cut-off mark for your school of first choice.
                            </p>
                            <p>
                                However, you may wish to choose anyone of the following Flagship Schools for admission:
                            </p>
                           <div class="alert alert-info">

                               <div class="col-md-12 mb-3">
                                   <div class="input-group">
                                     <div class="input-group-prepend">
                                       <span class="input-group-text">School</span>
                                     </div>
                                     <select class="form-control custom-select" v-model="form.school_id">
                                       <option value="">-- choose --</option>
                                       <option :value="sch.id" v-for="sch in schools" :key="sch.id">{{sch.school_name}}</option>
                                     </select>
                                   </div>
                                 </div>
                           </div>
                            <p>
                                Your response to the choice of any of the schools listed above is expected within 48hours as available spaces for admission are limited.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button @click="changeSchool()" class="btn btn-sm btn-warning">Change School</button>
                        </div>
                    </div>
                </div>
            </div>

    <!-- create Application modal -->
    <b-modal
      id="instruction"
      size="md"
      hide-footer
      title="Instruction"
    >
      <div class="alert alert-info text-center">
        <h3>Please Login with your Learner Identification Number to complete this action </h3>
      </div>
      <div class="modal-footer">
        <inertia-link :href="'/login'" class="btn btn-primary" >Login</inertia-link>
    </div>
    </b-modal>
          
    </section>
</template>

<script>
export default {
  props: {
    data: [],
    school: [],
    analytics: Object | Array,
  },
  methods: {
    getAvailableSchool(form_number, id) {
      this.form.form_number = form_number;
      this.form.id = id;
      axios
        .get("../" + form_number + "/available_schools")
        .then((data) => {
          this.schools = data.data;
        })
        .catch((err) => {
          console.log("there is an error");
        });
    },

    getCurrentData(applicant_id, id) {
      this.form = applicant_id;
    },
    changeSchool() {
      this.loading = true;
      axios
        .post("../" + this.form.id + "/change_school", this.form)
        .then((res) => {
          toastr.success("School Changed Successfully");
          window.location.reload("/");
        })
        .catch((err) => {
          this.swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  data() {
    return {
      schools: {},
      form: {},
    };
  },
  mounted() {},
};
</script>

<style>
</style>