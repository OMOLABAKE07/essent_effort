<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row">
          <div class="col-sm-4">
            <img
              :src="result.st_image"
              alt="Avatar 5"
              style="height: 200px; width:200px; border: 4px solid #eee; border-radius: 15px;"
            />
          </div>

          <div class="col-sm-8">
            <div class="col-sm-12">

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Student's Name :</h6>
                  </div>
                  <h6 class="ml-2 text">{{ result.st_fullname }}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Student's Reg Number :</h6>
                  </div>
                  <h6 class="ml-2 text">{{ result.st_user_id }}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Session Term :</h6>
                  </div>
                  <h6 class="ml-2 text">{{filtering.sessName}} </h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Class :</h6>
                  </div>
                  <h6 class="ml-2 text">{{filtering.className}}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Subject :</h6>
                  </div>
                  <h6 class="ml-2 text">{{filtering.subjName}}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Result Edited By :</h6>
                  </div>
                  <h6 class="ml-2 text">{{ result.fullname }} - ({{result.us_user_id}})</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Result Entry Type :</h6>
                  <div  class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': result.type == 'new',
                                    'badge-warning': result.type == 'edit' }"> {{result.type}} </div>
                  </div>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Number of times Edited :</h6>
                  </div>
                  <h6 class="ml-2 text">{{stat}} </h6>
                </div>
              </div>


              <!-- <div class="col-md-12 mb-2">
                <div class="ml-1 badge badge-pill badge-success badge-success">Active</div>
              </div> -->
            </div>
          </div>
        </div>
        <div class="container-fluid bg-success text-white mt-3 px-3 py-1">
          <p style="margin-bottom:0.2rem !important;" class="font-weight-bold">
            <i class="fa fa-info-circle mr-2"></i> RESULT INFORMATION
          </p>
        </div>
        <div class="col-md-12">
            <div class="row ">
                <div class="col-md-6  mt-3">
                    <h4 class="mb-2 text-center">Old Scores</h4>

                    <!-- <div class="scroll-area-lg"> -->

                    <div class=" card card-body shadow-none">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                    <thead>
                        <tr>
                        <th v-for="(type, index) in caType" :key="type.display_name"
                                :value="index">Old {{type.display_name}}</th>
                        <th> Old Exam</th>
                        <th>Old Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td v-for="(ca,i) in JSON.parse(result.old_ca)" :key="i+2"  :class="{ 'display' : result.old_ca == null  }">
                            {{ca.entities | entityTotal(JSON.parse( result.new_ca))}}
                        </td>
                        <td v-for="(ca,i) in JSON.parse(result.new_ca)" :key="i+22" :class="{ 'display' : result.old_ca != null  }">
                            {{ca.entities | entityTotalForNull(JSON.parse( result.new_ca))}}
                        </td>
                        <td v-if="result.old_exam_score != null">
                        {{result.old_exam_score}}
                        </td>
                        <td v-else>
                            -
                        </td>
                        <td v-if="result.old_exam_score != null">
                            {{result.old_exam_score | overallTotal(JSON.parse(result.old_ca))}}
                        </td>
                        <td v-else>
                            -
                        </td>
                        </tr>
                    </tbody>
                    </table>
                    </div>
                <!-- </div> -->




                </div>

                <div class="vl mt-5"></div>

                <div class="col-md-5  mt-3">
                    <h4 class="mb-2 text-center">New Scores</h4>
                    <!-- <div class="scroll-area-lg"> -->

                    <div class="card card-body shadow-none">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                    <thead>
                        <tr>
                        <th v-for="(type, index) in caType" :key="type.display_name +2"
                                :value="index">New {{type.display_name}}</th>
                        <th> New Exam</th>
                        <th>New Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                        <td v-for="(ca,i) in JSON.parse(result.new_ca)" :key="i+1">
                            {{ca.entities | entityTotal}}
                        </td>
                        <td>
                        {{result.new_exam_score}}
                        </td>
                        <td>
                            {{result.new_exam_score | overallTotal(JSON.parse(result.new_ca))}}
                        </td>

                        </tr>
                    </tbody>
                    </table>
                    </div>
                <!-- </div> -->




                </div>
            </div>

            <div class="d-block text-center card-footer">
                <button  type="button" class="mr-2 btn btn-danger btn-lg" @click="considerResult(result, 'dissapproved')">❌ DISAPPROVE RESULT</button>
                <button type="button" class="btn btn-primary btn-lg" @click="considerResult(result, 'approved')">APPROVE RESULT ✅</button>
            </div>
        </div>

      </div>

   <br>


  </div>
</template>


<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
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
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    trend: Trend,
    Spinner,
    "font-awesome-icon": FontAwesomeIcon,
  },
props:{
    result:{},
    filtering:{},
},
data(){
    return{
        subheading:"",
        icon: "pe-7s-news-paper icon-gradient bg-mean-fruit",
        loading:false,
        caType:{},
        stat:0,
    }
},
filters: {
   //total CA
  entityTotal(ent, newca){
    if (ent != null) {
      let entity = Object.entries(ent);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].score);
      });
      return (tot)?+(Math.round(tot + "e+2")  + "e-2"):'-';

    }else{
      // console.log(newca)
      let entity = Object.entries(newca);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].max_score);
      });
      return '-';
    }
  },

  //display name
  entitydisplay(ent, newca){
      let entity = Object.keys(ent);
      let tot = '';

    //   console.log(typeof entity)
    entity.forEach(e => {
    //   console.log(e)
         tot = e.display_name;
    });
      return tot;

    if (ent != null) {
    //   let entity = Object.entries(ent);
    //   let tot = 0;
    //   newca.forEach(e => {
    //       console.log(e)
    //      tot = e.display_name;
    //   });
    //   return tot;

    }
  },

   //total CA for null
  entityTotalForNull(ent, newca){
    if (ent != null) {
      let entity = Object.entries(ent);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].max_score);
      });
      return '-';

    }
  },

  //overall total
  overallTotal(ex,ca){
    if (ca != null) {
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

    }else{
      return '-';
    }
  }
},
methods:{
    //get ca type
    getType(){
      this.loading = true;
      this.errors = [];
      axios
          .post(route('result.admin.uploads.marks_configuration'),{progId:this.filtering.progId, sessTerm:this.filtering.sessionTermID})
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
    //func to change result status
    considerResult(results, status){
      this.$swal({
        icon: "warning",
        title: "Vet Result Changes ",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let uri = route("result.edit.admin.edited.scores.consider")
          axios
            .post(uri,{ results, status})
            .then(() => {
              this.$swal("Success", "Operation Successful", "success");
              this.$emit('result-vetted')
              this.closeMe()
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    //no of times edited
    statistics(){
      axios
        .post(route("result.edit.admin.edited.statistics.fetch"), {result:this.result})
        .then(res =>{
            this.stat = res.data;
        })
    },

    closeMe() {
      this.$bvModal.hide("vet-result");
    },

},
mounted(){
    this.statistics();
    this.getType()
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

    .display{
      display: none;
    }
.vl {
  border-left: 2px solid green;
  height: 100px;
}
</style>
