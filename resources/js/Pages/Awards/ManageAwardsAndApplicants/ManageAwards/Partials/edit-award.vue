<template>
    <div class="main-card card">
    <VueElementLoading :active="awardLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="editAward">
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
import VuePerfectScrollbar from "vue-perfect-scrollbar";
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
        data:{}
    },
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    data() {
        return {
            awardLoading: false,
            programmes: {},
           form: new Form(this.data),
           errorMsg:''
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("edit-award");
        },
        editAward(){
            this.awardLoading = true;
            this.form.post('/awards/admin/manage-admin/edit_award')
            .then(({ data }) => {
                this.awardLoading = false;
                this.$emit('editedAward');
                toastr.success("Award Edited Successfully");

                this.closeMe();
            })
            .catch((err) => {
                this.awardLoading = false;
                
                if(err.response.data.message.errors) {
                    toastr.error(err.response.data.message);
                 this.errorMsg = err.response.data

                }
                else {
                    toastr.error('Unable to edit');
                }
            }).finally(() => {
                this.awardLoading = false;
            });
        },
    },
    mounted(){
    }
}
</script>
<style scoped>

</style>