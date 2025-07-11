<template>
    <div class="main-card card">
    <VueElementLoading :active="winnerLoading" spinner="line-scale" color="var(--primary)" />
        <div class="card-body">
           <div v-if="errorMsg !== ''" class="mb-3 alert alert-danger shadow-sm">
              <p> {{errorMsg.message}}</p>
              <ul class="mb-0" v-for="(keys, i) in Object.keys(errorMsg.errors)" :key="i">
                <li v-for="(msg,index) in errorMsg.errors[keys]" :key="index">{{msg}}</li>
              </ul>
           </div>
           <div  >
                <table 
                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                >
                    <thead>
                    <tr>
                        <th >#</th>
                        <th >Name</th>
                        <th >Award</th>
                        <th >Session</th>
                        <th >Score</th>
                        <th >Action</th>
                    </tr>
                    </thead>
                    <tbody >
                    <tr  v-for="(s,i) in current_adjusted" :key="i">
                        <td>{{i + 1}}</td>
                        <td>{{(s.full_name)? s.full_name : s.sch_name}}</td>
                        <td>{{(s.name)}}</td>
                        <td>{{s.session_name}}</td>
                        <td>{{(s.scores)}}</td>
                        <td>
                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                    <font-awesome-icon icon="th"/>
                                </span>
                                    <div> 
                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="setAsWinner(s)"
                                        >
                                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                            <span>Make Winner</span>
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
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        </div>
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
    props: {
        my_modal: Object,
        phetSubjects:[],
        data:{},
        current:Array,
        current_adjusted:[]
    },
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    metaInfo() {
        return {
        title: "EDUTAMS - Create Student"
        };
    },
    data() {
        return {
            winnerLoading: false,
            programmes: {},
            allApplicants:{},
           form: new Form(
               this.data
           ),
           errorMsg:''
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("pick-winner");
        },
        // setAsWinner(winner_details){
            
        // }
        setAsWinner(winner_details) {
            this.loading=true;
            this.$swal({
                icon: "warning",
                title: "Set Award Winner",
                text: "Are you sure you want to perform this operation?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                axios.post(this.route('awards.admin.manage-admin.set_as_winner'), winner_details)
                .then(res => {
                        toastr.success('Winner Selected for currnet session!!!');
                        this.closeMe()
                }).catch( err => {
                    toastr.error('Unable to  set Applicant as winner');
                })
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        }
     
    },
    mounted(){
        this.current_adjusted = this.current
        if(this.current_adjusted[0].scores == null){
            this.current_adjusted = [];
        }
        
    }
}
</script>
<style scoped>

</style>