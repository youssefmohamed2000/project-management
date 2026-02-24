export default defineEventHandler(async (event) => {
  const body = await readBody(event)
  const token = body.token 

  setCookie(event, "token", token, {
    // httpOnly: true,
    sameSite: "lax",
    expires: new Date(Date.now() + 1000 * 60 * 60 * 24 * 365), // 1 year
  })

  return { message: "Cookie set" }
})
