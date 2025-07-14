<template>
    <div class="-card card">
    <VueElementLoading :active="addScoreLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="addScore">
        <div class="card-body">

            <div class="row">
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Score</span>
                        </div>
                        <input type="number" max="40" class="form-control" v-model="current.bece_score"  required
                        />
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
        current:Object,
        filters:Object
    },
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    data() {
        return {
            applicant_id:'',
            addScoreLoading: false,
            all_sessions:{},
            form:{},
            // data:this.current.data,
        }
    },
    methods: {

        closeMe() {
            this.my_modal.hide("add-score");
        },
        addScore(rec){
            this.addScoreLoading = true;
            let payload={
                details:this.current.bece_score,
                user_id:this.current.bece_id,
                filters:this.filters
            }
            axios.post(this.route('learners_enrollment.bece.script_distribution.admin.teacher-mapping.add_score'), payload)
            .then(res => {
                this.addScoreLoading = false;
                this.closeMe();
                this.$emit('scoreAdded')
                toastr.success('Score added successfully');
            }).catch( err => {
                this.addScoreLoading = false;
                toastr.error('Unable to  add Score');
            })
            .finally(
                this.addScoreLoading = false
            )
            this.form='';
        },

    },
    mounted(){
        // console.log(this.current);
        // console.log(this.filters);
    }
}
</script>
<style scoped>

</style>
