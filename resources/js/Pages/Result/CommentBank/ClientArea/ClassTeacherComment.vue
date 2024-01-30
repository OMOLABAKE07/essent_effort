<template>
  <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="addcomments">
        <div >
            <!-- <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Comment Type</span>
                    </div>
                    <select class="form-control custom-select"
                    name="type"
                    required
                    :class="{ 'is-invalid': form.errors.has('type') }"
                    v-model="filters.type" @change="ResComments()">
                        <option value="">--Select Type--</option>
                        <option value="positive">Positive</option>
                        <option value="negative">Negative</option>
                    </select>
                    <has-error :form="form" field="type"></has-error>
                </div>
            </div> -->

            <div class="col-md-12 mb-4" >
                <span class="input-group-text">Comment</span>
                <textarea name="" id="" v-model="form.comment" class="form-control" rows="5">
                </textarea>

                <!-- <input type="text" list="comm" class="form-control custom-select" v-model="form.comment" style="height: 125px;"/>
                    <datalist id="comm">
                    <option v-for="(com,i) in comments" :key="i">{{com.comment}}</option>
                    </datalist> -->
            </div>
        </div>

        <div class="d-block text-right card-footer">
            <button type="submit" class="btn btn-primary btn-sm  float-right" >Update</button>
            <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
        </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import toastr from "toastr";



export default {
props:{
    registration: Object
},
components:{
    VueElementLoading,
},
data(){
    return{
    loading:false,
    check:false,
    comments:{},
    filters:{
        type:"",
    },
    form:new Form ({
        comment: this.registration.prev_comment,
        st_reg_id: this.registration.regid,
    })
}
},
methods:{
    addcomments(){
        this.loading = true;
        this.form
            .post(route("result.admin.comments.client.class_teacher_update"))
            .then((res) => {
                this.loading = false;
                toastr["success"]("Class Teacher comment added successfully","Success");
                this.registration.prev_comment = res.data;
                this.$emit('teacher_comment_added', this.registration)
                this.closeMe();
            })
            .catch((err) => {
                this.loading = false;
                this.$swal("Error", "Comment not Saved","error");
            });
    },
    //get result comment
      ResComments(url = false){
        this.loading = true;
        let uri = route("result.admin.comments.bank.get")
        axios
        .post(uri, {filters:this.filters})
        .then((res) => {
          this.comments = res.data;
          this.loading = false;
        //   this.form.comment = '';
        })
        .catch((err) => {
          swal("Error", "unable to get Comments", "error");
          this.loading = false;
        })
      },
    closeMe() {
        this.$bvModal.hide("teachers-comment");
    },
},
mounted(){
    // this.ResComments();
}
}
</script>

<style scoped>

</style>
