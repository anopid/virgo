import Pusher from 'pusher-js'

let pusherInstance: Pusher | null = null

export function getPusherInstance(token: string): Pusher {
  if (pusherInstance) {
    return pusherInstance
  }

  pusherInstance = new Pusher(import.meta.env.VITE_PUSHER_APP_KEY, {
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    authEndpoint: `${import.meta.env.VITE_API_URL}/broadcasting/auth`,
    auth: {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    },
  })

  return pusherInstance
}

export function disconnectPusher(): void {
  if (pusherInstance) {
    pusherInstance.disconnect()
    pusherInstance = null
  }
}

export function getPusher(): Pusher | null {
  return pusherInstance
}
