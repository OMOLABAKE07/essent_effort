<template>
  <div>
    <VueElementLoading
      :active="instLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="EditPosition">
      <div class="row mb-3 mt-3">
        <div class="col-md-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"> Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.position_name"
              name="position_name"
            />
            <has-error :form="form" field="position_name"></has-error>
          </div>
        </div>
        <div class="col-md-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Status</span>
            </div>
            <select
              class="form-control custom-select"
              id=""
              v-model="form.status"
              name="status"
              required
            >
              <option value>--Select Status--</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>

        <div class="col-md-12">
          <button type="submit" class="btn btn-primary btn-sm float-right">
            Save
          </button>
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm float-right"
            @click="closeMe"
          >
            Cancel
          </button>
        </div>
      </div>
    </form>
  </div>
</template>
  
  <script>
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import { text } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";

export default {
  props: {
    my_modal: Object,
    position: {},
  },
  components: {
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      form: new Form(this.position),
      instLoading: false,
    };
  },

  methods: {
    //function to edit subject
    EditPosition() {
      this.instLoading = true;
      // console.log(this.form);
      this.form
        .post(this.route("core.users.position.edit_position"))
        .then(({ data }) => {
          this.instLoading = false;
          this.$emit("success");
          this.closeMe();
          toastr["success"]("Updated Successfully", "Update Successful");
        })
        .catch((err) => {
          this.instLoading = false;
          swal("Error", this.getMessage("failedMessage"), "error");
        });
    },
    closeMe() {
      this.$bvModal.hide("edit-position");
    },
  },

  mounted() {},
};
</script>
  