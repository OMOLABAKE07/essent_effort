<template>
  <div>
    <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
              Consider Result
            </div>
            <!-- <div class="btn-actions-pane-right actions-icon-btn" v-if="results.length > 0 && filter.selectedSubj != ''">
              <inertia-link type="button" class="btn btn-alternate btn-lg"
                :href="'/result/admin/report/analytics/consider-result/' + results[0].allocation_id">
                View Performance Analytics
              </inertia-link>
            </div> -->
        </div>
        <div class="card-body">
              <div class="row mb-3">

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.sessionTermID" >
                        <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.session_name + " " + st.term.term_name}}</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Program</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.progId" @change="getClasses(filter.progId)">
                        <!-- <option value="">-- Select Programme -- </option> -->
                        <option v-for="prog in programmes" :key="prog.id"
                            :value="prog.id">{{prog.name}}
                        </option>
                      </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text" v-if="getClassesLoading == true">
                        <i class="fa fa-spinner fa-pulse fa-1x"></i>
                      </span>
                      <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.classDescId" @change="getSubject(filter.classDescId)">
                        <!-- <option value="">-- Select Class --</option> -->
                        <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id"
                        :value="class_desc.class_description_id">{{class_desc.className}}</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text" v-if="getSubjectLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                          <span class="input-group-text" v-else> Subject</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.selectedSubj" >
                            <!-- <option value="">-- Select Subject --</option> -->
                            <option v-for="(subj,index) in class_subject" :key="index"
                            :value="subj.subject_id">{{subj.subject_name}}</option>
                        </select>
                    </div>
                </div>
              </div><br>
              <div v-if="(results.length > 0) && spa_approval==false && $page.props.auth.roles.includes('school_admin')" class="d-block text-center card-footer">
                <button type="button" class="btn btn-primary btn-lg mr-2" @click="changeStatus('approved',results)">APPROVE RESULT ✅</button>
                <button  type="button" class="btn btn-danger btn-lg" @click="changeStatus('dissapproved',results)">❌ DISAPPROVE RESULT</button>
            </div>
            <div v-if="(results.length > 0) && !$page.props.auth.roles.includes('school_admin')" class="d-block text-center card-footer">
                <button type="button" class="btn btn-primary btn-lg mr-2" @click="changeStatus('approved',results)">APPROVE RESULT ✅</button>
                <button  type="button" class="btn btn-danger btn-lg" @click="changeStatus('dissapproved',results)">❌ DISAPPROVE RESULT</button>
            </div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div v-if="results.length > 0" class="scroll-area-lg">
                <div class="mb-3 card card-body shadow-none">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                    <thead>
                        <tr>
                        <th width="3%">#</th>
                        <th width="7%">Photo</th>
                        <th width="10%">Student Reg</th>
                        <th>Student Name</th>
                        <th v-for="(type, index) in caType" :key="type.display_name"
                                :value="index">{{type.display_name}}</th>
                        <th>Exam</th>
                        <th>Total</th>
                        <th width="10%">Status</th>
                        <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(res, index) in results" :key="index">
                        <td>
                            {{index + 1}}
                        </td>
                        <td>
                            <img style="width:40px"
                            class="img-fluid rounded-circle"
                            :src="res.image"
                            alt="Student Image"
                        />
                        </td>
                        <td>
                        {{res.userid}}
                        </td>
                        <td>
                        {{res.fullname }}
                        </td>
                        <td v-for="(ca,i) in JSON.parse(res.ca)" :key="i">
                            {{ca.entities | entityTotal}}
                        </td>
                        <td>
                        {{res.exam_score}}
                        </td>
                        <td>
                            {{res.exam_score | overallTotal(JSON.parse(res.ca))}}
                        </td>
                        <td v-if="$page.props.auth.roles.includes('school_admin')">
                            <div class="ml-1 badge badge-pill badge-success badge-success"
                            :class="{ 'badge-success': res.spa_approval == 'approved',
                                        'badge-danger': res.spa_approval == 'dissapproved',
                                        'badge-info': res.spa_approval == 'pending' }"> {{res.spa_approval}} </div>
                        </td>
                        <td v-else>
                            <div class="ml-1 badge badge-pill badge-success badge-success"
                            :class="{ 'badge-success': res.principal_approval == 'approved',
                                        'badge-danger': res.principal_approval == 'dissapproved',
                                        'badge-info': res.principal_approval == 'pending' }"> {{res.principal_approval}} </div>
                        </td>
                        <td>
                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                <button type="button" tabindex="0" class="dropdown-item" >
                                    <inertia-link style="width: 100% !important"
                                    :href="'/result/client/cascores/'+res.u_id+'/'+filter.sessionTermID"
                                    class="profile"><span>View CA Report</span>
                                    </inertia-link>
                                </button>
                                </div>
                                <div v-if="res.principal_approval=='approved'">
                                <button type="button" tabindex="0" class="dropdown-item" >
                                    <inertia-link style="width: 100% !important"
                                    :href="'/result/reportsheet/'+res.u_id+'/'+filter.sessionTermID"
                                    class="profile"><span>View Full Result</span>
                                    </inertia-link>
                                </button>
                                </div>
                            </b-dropdown>
                            </div>
                        </td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </div>
            <div v-if="resultMsg != '' && filter.selectedSubj != ''" class="alert alert-info text-center">
              <b>{{ resultMsg }}</b>
            </div>
            <div v-if="(results.length > 0) && spa_approval==false && $page.props.auth.roles.includes('school_admin')" class="d-block text-center card-footer">
                <button type="button" class="btn btn-primary btn-lg mr-2" @click="changeStatus('approved',results)">APPROVE RESULT ✅</button>
                <button  type="button" class="btn btn-danger btn-lg" @click="changeStatus('dissapproved',results)">❌ DISAPPROVE RESULT</button>
            </div>
            <div v-if="(results.length > 0) && !$page.props.auth.roles.includes('school_admin')" class="d-block text-center card-footer">
                <button type="button" class="btn btn-primary btn-lg mr-2" @click="changeStatus('approved',results)">APPROVE RESULT ✅</button>
                <button  type="button" class="btn btn-danger btn-lg" @click="changeStatus('dissapproved',results)">❌ DISAPPROVE RESULT</button>
            </div>
        </div>

    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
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
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
data(){
    return{
        loading:false,
        getSubjectLoading:false,
        getClassesLoading:false,
        sesterm:{},
        class_descriptions:{},
        school_id: this.$page.props.auth.school.id,
        class_subject:{},
        results:[],
        resultsCA:{},
        caType:{},
        programmes: {},
        filter:{
            sessionTermID:"",
            selectedSubj:"",
            progId:"",
            classDescId:"",
            schoolId: this.$page.props.auth.school.id,
        },
        resultMsg: '',
        spa_approval: false
    }
},
filters: {
   //total CA
  entityTotal(ent){
    let entity = Object.entries(ent);
    let tot = 0;
    entity.forEach(e => {
       tot = tot  + Number(e[1].score);
    });
    return (tot)?+(Math.round(tot + "e+2")  + "e-2"):'-';
  },

  //overall total
  overallTotal(ex,ca){
    let arr = Object.entries(ca);
    let tot = 0;

    arr.forEach(a => {
      let ent = Object.entries(a[1].entities);
      ent.forEach(e => {
        tot = tot  + Number(e[1].score);
      });
    });
    let overall = tot + Number(ex);
    return (overall)?+(Math.round(overall + "e+2")  + "e-2"):'-';
  }
},
methods:{
    ////get all session term
    getAllSesterm(){
        this.loading = true;
        axios
        .get(route("api.get_session_term"))
        .then(res => {
            this.sesterm = res.data.data;
            let sessTerm = res.data.data.find(el => el.status == 'active');
            this.filter.sessionTermID = sessTerm.id
        })
        .catch(err => {
            // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },
    // function to get all programmes
    getProgramme(){
      this.loading = true;
      axios
          .get('/api/school-programme/' + this.school_id)
          .then((res) => {
            this.programmes = res.data.data;
            this.filter.progId = this.programmes[1].id;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },

    // function to get all classes
    getClasses(){
        this.getClassesLoading = true;
        axios
        .get("/result/admin/uploads/classes/fetch/" + this.filter.progId)
        .then((res) => {
            this.class_descriptions = res.data.data;
            this.filter.classDescId = res.data.data[0].class_description_id;
            this.class_descriptions.forEach(class_description => {
                Object.assign(class_description, {className: class_description.name + '  ' + class_description.armname.toUpperCase()})
            });
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    //func to get subject based on the class selected
    getSubject(){
          this.Tot_Classes = 0;
          this.subj_id = "";
          this.getSubjectLoading = true;
          axios
          .get("/api/programme-subject/" + this.filter.progId)
          .then((res) => {
              this.class_subject = res.data.data;
              this.filter.selectedSubj = res.data.data[0].subject_id
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.getSubjectLoading = false;
          });
    },
    //get ca type
    getType(){
      this.loading = true;
      this.errors = [];
      axios
          .post(route('result.admin.uploads.marks_configuration'),{progId:this.filter.progId, sessTerm:this.filter.sessionTermID})
          .then((res) => {
              this.caType = JSON.parse(res.data[0].ca_content);
          })
          .catch((err) => {
              // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
              this.loading = false;
          })
    },
    ////get student results
    getResults(filters = null, url = false){
        this.loading = true;
        let uri = url ? url: route("result.admin.consideration.scores.fetch")
        axios
        .post(uri,{filters:filters})
        .then(res => {
            this.results = res.data.results;
            this.resultMsg = res.data.message;
              //  this.caType = this.results ? this.results[0].ca: '' ;
            this.results.forEach((res) => {
              if (res.mname == null) {
                Object.assign(res, {
                  fullname: res.lname + "  " + res.fname,
                });
              } else {
                Object.assign(res, {
                  fullname:
                    res.lname + "  " + res.fname + "  " + res.mname,
                });
                }
            });
            let valObj = this.results.filter(function(elem){
                if(elem.spa_approval == 'pending') return elem.id;
            });
            if(valObj.length > 0){
                this.spa_approval = false
            } else {
                this.spa_approval = true;
            }
        })
        .catch(err => {
            // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },
    //func to change result status
    changeStatus(status, results){
      this.$swal({
        icon: "warning",
        title: "Consider Results ",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let uri = route("result.admin.consideration.status.toggle")
          axios
            .post(uri,{status, results, filter: this.filter })
            .then(() => {
              this.$swal("Success", "Operation Successful", "success");
              this.getResults(this.filter);
            })
            .catch((error) => {
              // this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

},
watch : {
  'filter.classDescId':function() {
      this.getSubject();
      this.getResults(this.filter);
      this.getType();
    },
  'filter.selectedSubj':function() {
    this.getResults(this.filter);
      this.getType();
      },
  'filter.sessionTermID':function() {
        this.getResults(this.filter);
        this.getType();
      },
  'filter.progId':function() {
    this.getClasses(this.filter.progId);
    this.getType();
    this.getResults(this.filter);
    },
},
mounted(){
    this.getAllSesterm();
    this.getProgramme();
},


}
</script>

<style scoped>
.profile{
      color: #16181b !important;
    }
    .profile:hover{
      text-decoration: none !important;
    }
    .img{
      width: 40px;
      height: 40px;
    }
</style>
