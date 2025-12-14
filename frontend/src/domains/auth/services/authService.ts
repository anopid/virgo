import { apiClient } from '@/shared/services/apiClient'
import type { AuthResponse, LoginCredentials, RegisterData, User } from '../types/auth.types'

interface ProfileResponse {
  user: User
}

export const authService = {
  async login(credentials: LoginCredentials): Promise<AuthResponse> {
    return apiClient.post<AuthResponse>('/login', credentials)
  },

  async register(data: RegisterData): Promise<AuthResponse> {
    return apiClient.post<AuthResponse>('/register', data)
  },

  async logout(): Promise<void> {
    return apiClient.post('/logout')
  },

  async getProfile(): Promise<User> {
    const response = await apiClient.get<ProfileResponse>('/profile')
    return response.user
  },
}
