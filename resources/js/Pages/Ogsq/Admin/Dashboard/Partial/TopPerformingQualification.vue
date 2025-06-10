<template>
  <div class="main-card mb-3 card">
    <div class="card-header">
      <h5 class="card-title mb-0">
        Top Training Centres by Certification Obtained
      </h5>
    </div>
    <div class="card-body">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>S/N</th>
            <th>Qualification</th>
            <th>Sector</th>
            <th class="text-center">No. Of Certification</th>
          </tr>
        </thead>
        <tbody v-if="paginatedCentres.length > 0">
          <tr v-for="(centre, index) in paginatedCentres" :key="centre.id">
            <td>{{ index + 1 }}</td>
            <td>{{ centre.qualification_name }}</td>
            <td>{{ centre.sector_name }}</td>
            <td class="text-center">
              {{ centre.total_certifications_obtained }}
            </td>
          </tr>
          <tr v-if="hasMore">
            <td colspan="6" style="text-align: center">
              <div>
                <button class="btn btn-success btn-sm" @click="viewMore()">
                  View More
                </button>
              </div>
            </td>
          </tr>
        </tbody>
        <tbody v-else>
          <tr>
            <td colspan="4">
              <div class="alert alert-info">
                <h5>No Record Found</h5>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      topCentres: [],
      paginatedCentres: [],
      pageSize: 10,
      currentPage: 1,
    };
  },
  computed: {
    hasMore() {
      return this.paginatedCentres.length < this.topCentres.length;
    },
  },
  methods: {
    async getTopQualificationByCenterCenter() {
      try {
        const res = await axios.post(
          this.route(
            "ogsq.training_center.admin.dashboard.top_Qualification_by_certification_obtained"
          )
        );
        this.topCentres = res.data.data;
        this.paginatedCentres = this.topCentres.slice(0, this.pageSize);
      } catch (err) {
        console.error(err);
      }
    },
    viewMore() {
      this.currentPage++;
      const nextRecords = this.topCentres.slice(
        0,
        this.currentPage * this.pageSize
      );
      this.paginatedCentres = nextRecords;
    },
  },
  mounted() {
    this.getTopQualificationByCenterCenter();
  },
};
</script>


<style scoped>
.card-header {
  background-color: #f8f9fa;
  border-bottom: 1px solid #dee2e6;
}

.form-control-sm {
  width: 150px;
  height: 30px;
  font-size: 0.875rem;
}

.table {
  margin-bottom: 0;
}

.table th {
  font-weight: 600;
  color: #6c757d;
  background-color: #f8f9fa;
  border-bottom: 2px solid #dee2e6;
}

.table td {
  vertical-align: middle;
  border-top: 1px solid #dee2e6;
}

.table-striped tbody tr:nth-of-type(odd) {
  background-color: rgba(0, 0, 0, 0.05);
}

.table-hover tbody tr:hover {
  background-color: rgba(0, 0, 0, 0.075);
}
</style>
