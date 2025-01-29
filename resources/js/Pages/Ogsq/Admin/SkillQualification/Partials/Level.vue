<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="col-md-12 text-right mb-3">
              <button class="btn btn-alternate" @click="addLvl()" type="button">
                Add More
              </button>
            </div>

            <div
              class="col-sm-12 mb-3 mt-3"
              v-for="(lvl, i) in qualification.levels"
              :key="i"
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Topic</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="lvl[`lvl-${i}`]"
                />
                <div class="input-group-append" v-if="i > 0">
                  <button type="button" class="btn btn-outline-danger">
                    <i class="fa fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Create Skill Area
        </button>
      </div>
    </form>
  </div>
</template>
      <script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
  },
  props: ["my_modal"],
  data() {
    return {
      loading: false,
      filters: {},
      newQualification: "",
      errorMessage: {},
      qualification: {
        levels: [],
      },
    };
  },
  methods: {
    addLvl() {
      this.qualification.levels.push({});
    },
  },
  mounted() {},
};
</script>
      