<template>
  <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
    <form @submit.prevent="save" enctype="multipart/form-data" >
      <div class="card-body shadow-none">
        <div class="row">
            <div class="col-md-12 my-1">
                <div class="alert alert-info">
                    <p>In summary, please tell us a reason for declining this request</p>
                    <p>This will also reflect on the sender's end </p>
                </div>
                <div class="input-group">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            Reason.
                        </div>
                    </div>
                    <input v-model="form.reason" type="text" class="form-control" name="" id="">

                </div>
            </div>
        </div>

      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button  type="submit" class="btn btn-danger btn-sm" >Decline</button>
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

export default {
    components:{
        VueElementLoading,
         'font-awesome-icon': FontAwesomeIcon,
    },
    props:['current', 'my_modal'],
    data(){
        return {
            loading:false,
            form:{},
            schoolcode:'',
            user:{state_of_origin:''},
            states:[],
            data:{},
            sessionActive:{},
            getLgaLoading:false,
            lgas:[],
            classes:[],
            originalData:{userRecords:{class_programme_id:'', class_name:''}, relatedClassess:[]},
        }
    },
    methods:{
        save(){
            this.loading = true;
          axios
            .put(this.route("data_update_request.change-status"), {
                id: this.current.id,
                status: 'declined',
                message: this.form.reason
            })
            .then((res) => {
				this.$emit("created");
              toastr.success("Action successful");
              this.closeMe()
            })
            .catch((err) => {
                if(err.response.status==400) {
                    return this.$swal("Error", "Network Issue.Pls try again ", "error");

                }
                this.$swal("Error", "Something went wrong, please try again later ", "error");

            })
            .finally(() => {
              this.loading = false;
            });

        },

        closeMe(){
            this.my_modal.hide("decline");
        },


    },

    mounted(){
        // this.getActiveSession()
        // this.getAllState()
        // axios
        // .get('/dashboard/admin/subSchool')
        // .then((res) => {
        //     this.schoolcode = res.data.school_state_code ?? this.$page.tenant.school_code;

        // })
    }

}
</script>

<style>

</style>
