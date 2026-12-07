import apiClient from './api';

const inquiryService = {
  async list(params = {}) {
    const response = await apiClient.get('/admin/inquiries', { params });
    return response.data;
  },

  async show(id) {
    const response = await apiClient.get(`/admin/inquiries/${id}`);
    return response.data;
  },

  async destroy(id) {
    const response = await apiClient.delete(`/admin/inquiries/${id}`);
    return response.data;
  },
};

export default inquiryService;
