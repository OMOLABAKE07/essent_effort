<template>
    <div class="-card card">
    <VueElementLoading :active="createAwardLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createAward">
        <div class="card-body">
         
            <div class="row">
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Award Title</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.name"  required 
                        />
                    </div>
                    <p></p>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Description</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.description"  required 
                        />
                    </div>
                    <p></p>
                </div>
               
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Status</span>
                        </div>
                        <select class="form-control custom-select" v-model="form.status" name="status"   required>
                            <option value="">-Choose-</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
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
    props: {
        my_modal: Object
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
            form:{}
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("create-award");
        },
        createAward(){
            this.createAwardLoading = true;
            axios.post(this.route('awards.admin.manage-admin.create_award'), this.form)
            .then(res => {
                this.createAwardLoading = false;
                this.closeMe();
                this.$emit('created')
                toastr.success('Award has been created successfully');
            }).catch( err => {
                this.createAwardLoading = false;
                toastr.error('Unable to  create award');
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
        this.getAllSessions();
    }
}
</script>
<style scoped>

</style>