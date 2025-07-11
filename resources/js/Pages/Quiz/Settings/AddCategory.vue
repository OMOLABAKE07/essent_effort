<template>
    <div>
        <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
        <form @submit.prevent="addCategory">
            <div class="row mb-3 mt-3">
              <div class="col-md-12 mb-4">
                  <div class="input-group">
                      <div class="input-group-prepend">
                      <span class="input-group-text">Category Name</span>
                      </div>
                      <input
                      type="text"
                      class="form-control"
                      placeholder="Name of category"
                      v-model="form.cat_name"
                      name="cat_name"
                      :class="{ 'is-invalid': form.errors.has('cat_name') }"
                      required
                      />
                  </div>
              </div>
  
              <div class="col-md-12 mb-4">
                  <div class="input-group">
                      <div class="input-group-prepend">
                      <span class="input-group-text">Status</span>
                      </div>
                      <select class="form-control custom-select"
                      name="status"
                      v-model="form.status"
                      :class="{ 'is-invalid': form.errors.has('status') }"
                      >
                          <option value="">--Select Status--</option>
                          <option value="active">Active</option>
                          <option value="inactive">Inactive</option>
                      </select>
                  </div>
              </div>               
              <div class="col-md-12">                
                  <button type="submit" class="btn btn-primary btn-sm  float-right" >Save</button>
                  <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
              </div>       
          </div>
        </form>
    </div>
</template>
  
<script>
import swal from "sweetalert";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
    components: {
        VueElementLoading,
    },
    props: {
    },
    data() {
        return {
            loading: false,
            form: new Form({
                cat_name: "",
                status: "",
                school_id: this.$page.props.auth.school.id
            }),
        }
    },
    methods: {
        getMessage(action, items) {
            const actionMap = {
            createSuccess: "Successfully created " + items.join(", "),
            };

            return actionMap[action] || "Operation Successful";
        },
        addCategory() {
            this.loading = true;
            console.log("Form data:", this.form.data());
            this.form
                .post("/quiz/admin/settings/add-category")
                .then((data) => {
                    this.loading = false;
                    // console.log("Response data:", data);
                    toastr["success"](
                        this.getMessage("createSuccess", ["Quiz Category"]), "Success"
                    );
                    this.$emit("cat-created");
                    this.closeMe();
                })
                .catch((err) => {
                    this.loading = false;
                    console.error("Error response:", err.response);
                    this.$swal("Error", "Category Creation Failed", "error")
                })
        },
        closeMe() {
            this.$bvModal.hide("add-category");
        },
        mount(){
            // console.log(this.school_id);
        }
    }

}
</script>
  
<style scoped></style>