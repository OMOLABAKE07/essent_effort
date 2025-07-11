<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="table-responsive">
        <table
          class="
            align-middle
            my-3
            table table-borderless table-striped table-hover
            m-2
          "
        >
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="40%">School Deatails</th>
              <th>
                <div class="text-center">Cut-Off Mark</div>
              </th>
              <th>Quota</th>
              <th>Used</th>
              <th width="5%">Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
  props: {
    my_modal: Object,
    current: Object,
  },
  components: {
    VueElementLoading,
  },
  data() {
    return {
      list: {},
      loading: false,
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("placed_list");
    },
    getPlacedStudent() {
      var url = this.route("core.structure.school.school_quota.placed", {
        school_id: this.current.placed_school,
        session_id: this.current.session_id,
      });
      this.loading = true;
      axios
        .get(url)
        .then((res) => {
          this.list = res.data.data;
        })
        .catch((err) => {
          //   this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getPlacedStudent();
  },
};
</script>

<style>
</style>
