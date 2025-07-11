<template>
    <div class="-card card">
    <VueElementLoading :active="createAwardLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createAward">
        <div class="card-body">
            <div class="mb-3 alert alert-info">
                <p>Please check the award you'd like to activate for this current session {{$page.props.active_session.session.session_name}} and click <strong>Save</strong> </p>
            </div>
            <table
              v-if="awards.length"
              class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            >
              <thead>
                <tr>
                  <th >#</th>
                  <th >Award Name</th>
                  <th >Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(s,i) in awards" :key="i" >
                  <td>{{i + 1}} </td>
                  <td>{{s.name}}</td>
                  <td>
                   <input type="checkbox" :value="s.id" v-model="awardTypeIds" class="form-control">
                  </td>
                </tr>
              </tbody>
            </table>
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
    props: {
        my_modal: Object,
        awards:Array,
        sessions:Array,
    },
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    data() {
        return {
            createAwardLoading: false,
            all_sessions:{},
            form:{},
            awardTypeIds:[]
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("activateawards");
        },
        createAward(){
            this.createAwardLoading = true;
            let payload = {
                awardTypeIds:this.awardTypeIds
            }
            axios.post(this.route('awards.admin.manage-admin.activate_award_for_session'),payload )
            .then(res => {
                this.createAwardLoading = false;
                this.closeMe();
                this.$emit('activated')
                toastr.success('Award has been Activated successfully');
            }).catch( err => {
                this.createAwardLoading = false;
                toastr.error('Unable to  activate award');
            })
            .finally( 
                this.createAwardLoading = false
            )
            this.form='';
        },
        // getAllSessions(){
        //     let url = this.route('api.sessions');
        //     axios.get(url)
        //     .then(res => {
        //         this.all_sessions = res.data;
        //     })
        // }
    },
    mounted(){
    }
}
</script>
<style scoped>

</style>