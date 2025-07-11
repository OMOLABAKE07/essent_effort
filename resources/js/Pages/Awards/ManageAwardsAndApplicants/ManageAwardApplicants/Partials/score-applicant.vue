<template>
    <div class="main-card card">
    <VueElementLoading :active="scoreApplicantLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="scoreApplicant">
        <div class="card-body">
           <div v-if="errorMsg !== ''" class="mb-3 alert alert-danger shadow-sm">
              <p> {{errorMsg.message}}</p>
              <ul class="mb-0" v-for="(keys, i) in Object.keys(errorMsg.errors)" :key="i">
                <li v-for="(msg,index) in errorMsg.errors[keys]" :key="index">{{msg}}</li>
              </ul>
           </div>
            <div class="row">
                <div class=" col-12 alert alert-info"> <strong>Please note that the maximum score is <span class="text-danger">100</span> </strong> </div>
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Score</span>
                        </div>
                        <input max="100" type="number"  class="form-control" v-model="current.scores"  required/>
                    </div>
                    <p></p>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </div>
    </form>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import Spinner from "vue-spinkit";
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
    // props: {
    //     my_modal: Object,
    //     phetSubjects:{},
    //     current:Object,
    //     currentt:Object,
    // },
    props:['my_modal', 'current'],
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    data() {
        return {
            scoreApplicantLoading: false,
            programmes: {},
            form: {},
            errorMsg:''
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("score-applicant");
        },
        scoreApplicant(){
            this.scoreApplicantLoading = true;
            if(this.current.scores > 100){
                this.$swal("Cancelled", "Your input is more than 100. Please enter a score less than 100", "info");
                this.current.scores = '';
                this.scoreApplicantLoading = false;
            }else{
            //Award type 1 = Best Teachers, Award Type 2 = Best Admin, Award Type 3 = Best School
                let payload={
                    details:this.current.scores,
                    user_id:this.current.user_id,
                    sch_id:this.current.sch_id,
                    session:this.current.session
                }
                let url = (this.current.award_type_id == 1) ? 
                        'awards.admin.best_teachers.submit_score' : 
                        (this.current.award_type_id == 2) ?
                        'awards.admin.best_admin.submit_score' :
                        'awards.admin.best_school.submit_score'
                axios.post(this.route(url), payload)
                .then(({ data }) => {
                    this.scoreApplicantLoading = false;
                    this.$emit('score-created');
                    toastr.success("Score Added Successfully");

                    this.closeMe();
                })
                .catch((err) => {
                    this.scoreApplicantLoading = false;
                    
                    if(err.response.data.message.errors) {
                        swal("Error", err.response.data.message, "error");
                    this.errorMsg = err.response.data

                    }
                    else {
                        // swal("Error", this.getMessage("createFailed", ['Phet']), "error");
                    }
                }).finally(() => {
                    this.scoreApplicantLoading = false;
                });
            }
        }
    },
    mounted(){
        // this.form.phet_subject_id = this.phetSubjects.id;
    }
}
</script>
<style scoped>

</style>